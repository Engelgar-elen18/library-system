<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'название' => 'required|min:3|max:255',
            'автор' => 'required|min:2|max:255',
            'жанр' => 'nullable|string',
            'международный_стандартный_книжный' => 'required|unique:books|min:10|max:20',
            'год' => 'required|integer|min:1800|max:' . date('Y'),
            'экземпляры' => 'required|integer|min:1'
        ]);

        Book::create([
            'название' => $request->название,
            'автор' => $request->автор,
            'жанр' => $request->жанр,
            'международный_стандартный_книжный' => $request->международный_стандартный_книжный,
            'год' => $request->год,
            'экземпляры' => $request->экземпляры,
        ]);

        return redirect()->route('books.index')->with('успех', 'Книга добавлена!');
    }

     public function destroy($id)
    {
        $book = Book::findOrFail($id);
        
        // Проверяем, есть ли выданные книги (не возвращённые)
        $hasActiveLoans = \App\Models\Loan::where('книга_id', $id)
            ->whereNull('фактическая_дата_возврата')
            ->exists();
        
        if ($hasActiveLoans) {
            return redirect()->route('books.index')->with('ошибка', 'Нельзя удалить книгу, которая выдана читателю!');
        }
        
        $book->delete();
        return redirect()->route('books.index')->with('успех', 'Книга удалена!');
    }
 }
