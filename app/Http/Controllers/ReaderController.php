<?php

namespace App\Http\Controllers;

use App\Models\Reader;
use App\Models\Loan;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    public function index()
    {
        $readers = Reader::all();
        return view('readers.index', compact('readers'));
    }

    public function create()
    {
        return view('readers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|min:3|max:255',
            'card_number' => 'required|unique:readers',
            'phone' => 'nullable',
            'email' => 'nullable|email'
        ]);

        Reader::create([
            'full_name' => $request->full_name,
            'card_number' => $request->card_number,
            'phone' => $request->phone,
            'email' => $request->email
        ]);

        return redirect()->route('readers.index')->with('успех', 'Читатель добавлен!');
    }

    // 👇 НОВЫЙ МЕТОД SHOW - ВСТАВЛЯЕМ СЮДА 👇
    public function show($id)
    {
        $reader = Reader::findOrFail($id);
        $loans = Loan::with(['book'])
            ->where('читатель_id', $id)
            ->orderBy('дата_выдачи', 'desc')
            ->get();
        return view('readers.show', compact('reader', 'loans'));
    }
    // 👆 КОНЕЦ НОВОГО МЕТОДА 👆
}
