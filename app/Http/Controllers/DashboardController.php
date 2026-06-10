<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reader;
use App\Models\Loan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ключевые метрики
        $totalBooks = Book::count();
        $totalReaders = Reader::count();
        
        // Сколько книг выдано (не возвращено)
        $booksOnHand = Loan::whereNull('фактическая_дата_возврата')->count();
        
        // Сколько должников (просрочка)
        $debtors = Loan::whereNull('фактическая_дата_возврата')
            ->where('плановый_срок_возврата', '<', Carbon::now())
            ->count();
        
        // Популярные книги (топ 5 по количеству выдач)
        $popularBooks = Loan::select('книга_id')
            ->with('book')
            ->selectRaw('count(*) as total')
            ->groupBy('книга_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
        
        // Невостребованные книги (никогда не выдавались)
        $unpopularBooks = Book::whereDoesntHave('loans')->get();
        
        return view('dashboard', compact(
            'totalBooks',
            'totalReaders',
            'booksOnHand',
            'debtors',
            'popularBooks',
            'unpopularBooks'
        ));
    }
}
