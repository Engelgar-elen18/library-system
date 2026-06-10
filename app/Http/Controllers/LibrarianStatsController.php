<?php

namespace App\Http\Controllers;

use App\Models\Librarian;
use App\Models\Shift;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LibrarianStatsController extends Controller
{
    // График работы библиотекарей
    public function schedule()
    {
        $librarians = Librarian::with('user')->get();
        $todayLibrarian = $this->getTodayLibrarian();
        return view('librarians.schedule', compact('librarians', 'todayLibrarian'));
    }

    // Статистика по библиотекарю
    public function stats($id)
    {
        $librarian = Librarian::with('user')->findOrFail($id);
        
        // Смены библиотекаря
        $shifts = Shift::where('librarian_id', $id)
            ->orderBy('дата', 'desc')
            ->get();
        
        // Общая статистика
        $totalShifts = $shifts->count();
        $totalServed = $shifts->sum('обслужено_читателей');
        $totalIssued = $shifts->sum('выдано_книг');
        $totalReturned = $shifts->sum('принято_книг');
        
        // Текущая смена (есть ли сегодня)
        $todayShift = Shift::where('librarian_id', $id)
            ->where('дата', Carbon::today()->format('Y-m-d'))
            ->first();
        
        return view('librarians.stats', compact(
            'librarian', 'shifts', 'totalShifts', 
            'totalServed', 'totalIssued', 'totalReturned', 'todayShift'
        ));
    }

    // Начать смену
    public function startShift(Request $request)
    {
        $librarianId = $request->librarian_id;
        
        if (!$librarianId) {
            $librarian = Librarian::where('user_id', auth()->id())->first();
            $librarianId = $librarian ? $librarian->id : null;
        }
        
        if (!$librarianId) {
            return redirect()->back()->with('ошибка', 'Библиотекарь не найден');
        }
        
        // Проверка, есть ли уже смена сегодня
        $existing = Shift::where('librarian_id', $librarianId)
            ->where('дата', Carbon::today()->format('Y-m-d'))
            ->first();
        
        if ($existing) {
            return redirect()->back()->with('ошибка', 'Смена на сегодня уже начата');
        }
        
        Shift::create([
            'librarian_id' => $librarianId,
            'дата' => Carbon::today()->format('Y-m-d'),
            'начало' => Carbon::now()->format('H:i:s'),
            'конец' => null,
            'обслужено_читателей' => 0,
            'выдано_книг' => 0,
            'принято_книг' => 0
        ]);
        
        return redirect()->back()->with('успех', 'Смена начата!');
    }
    
    // Завершить смену
    public function endShift(Request $request)
    {
        $librarianId = $request->librarian_id;
        
        if (!$librarianId) {
            $librarian = Librarian::where('user_id', auth()->id())->first();
            $librarianId = $librarian ? $librarian->id : null;
        }
        
        if (!$librarianId) {
            return redirect()->back()->with('ошибка', 'Библиотекарь не найден');
        }
        
        $shift = Shift::where('librarian_id', $librarianId)
            ->where('дата', Carbon::today()->format('Y-m-d'))
            ->first();
        
        if (!$shift) {
            return redirect()->back()->with('ошибка', 'Смена не найдена');
        }
        
        $shift->конец = Carbon::now()->format('H:i:s');
        $shift->save();
        
        return redirect()->back()->with('успех', 'Смена завершена!');
    }
    
    // Получить библиотекаря, который работает сегодня
    public static function getTodayLibrarian()
    {
        $daysMap = [
            'monday' => 'пн',
            'tuesday' => 'вт',
            'wednesday' => 'ср',
            'thursday' => 'чт',
            'friday' => 'пт',
            'saturday' => 'сб',
            'sunday' => 'вс'
        ];
        
        $today = strtolower(date('l'));
        $todayRu = $daysMap[$today] ?? 'пн';
        
        $librarian = Librarian::where('день_недели', $todayRu)
            ->with('user')
            ->first();
        
        return $librarian;
    }
}
