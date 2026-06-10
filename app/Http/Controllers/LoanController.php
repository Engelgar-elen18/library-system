<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reader;
use App\Models\Loan;
use App\Models\Librarian;
use App\Models\Shift;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['book', 'reader', 'librarian.user'])->get();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $books = Book::all();
        $readers = Reader::all();
        $librarians = Librarian::with('user')->get();
        return view('loans.create', compact('books', 'readers', 'librarians'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'reader_id' => 'required|exists:readers,id',
            'librarian_id' => 'required|exists:librarians,id',
            'плановый_срок_возврата' => 'required|date'
        ]);

        $book = Book::find($request->book_id);
        if ($book->экземпляры <= 0) {
            return redirect()->back()->with('ошибка', 'Книги нет в наличии!');
        }

        $book->экземпляры -= 1;
        $book->save();

        $loan = Loan::create([
            'книга_id' => $request->book_id,
            'читатель_id' => $request->reader_id,
            'librarian_id' => $request->librarian_id,
            'дата_выдачи' => Carbon::now()->format('Y-m-d'),
            'плановый_срок_возврата' => $request->плановый_срок_возврата,
            'фактическая_дата_возврата' => null,
            'просрочка' => false,
            'статус_возврата' => 'выдана'
        ]);

        $this->incrementIssued($request->librarian_id);

        return redirect()->route('loans.index')->with('успех', 'Книга выдана!');
    }

    public function returnLoan($id)
    {
        $loan = Loan::findOrFail($id);

        $book = Book::find($loan->книга_id);
        $book->экземпляры += 1;
        $book->save();

        $loan->фактическая_дата_возврата = Carbon::now()->format('Y-m-d');

        if (Carbon::now() > $loan->плановый_срок_возврата) {
            $loan->просрочка = true;
        }

        $loan->статус_возврата = 'возвращена';
        $loan->save();

        if ($loan->librarian_id) {
            $this->incrementReturned($loan->librarian_id);
        }

        return redirect()->route('loans.index')->with('успех', 'Книга возвращена!');
    }

    public function debtors()
    {
        $debtors = Loan::with(['book', 'reader'])
            ->whereNull('фактическая_дата_возврата')
            ->where('плановый_срок_возврата', '<', Carbon::now())
            ->get();

        return view('loans.debtors', compact('debtors'));
    }

    public function destroy($id)
    {
        $loan = Loan::findOrFail($id);
        
        if (!$loan->фактическая_дата_возврата) {
            $book = Book::find($loan->книга_id);
            if ($book) {
                $book->экземпляры += 1;
                $book->save();
            }
        }
        
        $loan->delete();
        return redirect()->route('loans.index')->with('успех', 'Запись о выдаче удалена!');
    }

    private function incrementIssued($librarianId)
    {
        $shift = Shift::where('librarian_id', $librarianId)
            ->where('дата', Carbon::today()->format('Y-m-d'))
            ->first();

        if ($shift) {
            $shift->выдано_книг += 1;
            $shift->обслужено_читателей += 1;
            $shift->save();
        }
    }

    private function incrementReturned($librarianId)
    {
        $shift = Shift::where('librarian_id', $librarianId)
            ->where('дата', Carbon::today()->format('Y-m-d'))
            ->first();

        if ($shift) {
            $shift->принято_книг += 1;
            $shift->save();
        }
    }
}
