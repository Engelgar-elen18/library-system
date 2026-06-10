<!DOCTYPE html>
<html>
<head>
    <title>Библиотекари - График работы</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #3e2723 0%, #4e342e 50%, #5d4037 100%);
            min-height: 100vh;
            animation: gradientShift 15s ease infinite;
            background-size: 200% 200%;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        .header {
            background: rgba(62, 39, 35, 0.85);
            backdrop-filter: blur(12px);
            color: #f5e6d3;
            padding: 25px 0;
            border-bottom: 1px solid rgba(245, 230, 211, 0.2);
            animation: fadeInUp 0.6s ease;
        }
        
        .container { max-width: 1400px; margin: 0 auto; padding: 0 30px; }
        h1 { font-size: 28px; font-weight: 600; }
        .subtitle { margin-top: 8px; opacity: 0.8; font-size: 14px; }
        
        .nav {
            display: flex;
            gap: 12px;
            margin: 30px 0;
            flex-wrap: wrap;
            animation: fadeInUp 0.7s ease;
        }
        
        .nav a {
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 40px;
            background: rgba(245, 230, 211, 0.12);
            color: #f5e6d3;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }
        
        .nav a:hover {
            background: #8d6e63;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .nav a.active {
            background: #8d6e63;
            color: #f5e6d3;
            box-shadow: 0 4px 15px rgba(141,110,99,0.4);
        }
        
        .content {
            background: rgba(245, 230, 211, 0.95);
            border-radius: 28px;
            padding: 35px;
            margin: 20px 0 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
            animation: fadeInUp 0.8s ease;
        }
        
        .today-card {
            background: linear-gradient(135deg, #5d4037, #4e342e);
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 35px;
            color: #f5e6d3;
            border-left: 5px solid #f5e6d3;
            animation: pulse 2s ease infinite;
        }
        
        .today-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .today-card p {
            margin: 8px 0;
            font-size: 15px;
        }
        
        .section-header { margin-bottom: 25px; }
        .section-header h2 { font-size: 24px; color: #3e2723; }
        
        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 20px;
            display: inline-block;
            margin: 2px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-start {
            background: #4e8d5e;
            color: white;
        }
        
        .btn-start:hover {
            background: #3d6b4a;
            transform: translateY(-2px);
        }
        
        .btn-end {
            background: #c62828;
            color: white;
        }
        
        .btn-end:hover {
            background: #b71c1c;
            transform: translateY(-2px);
        }
        
        .btn-stats {
            background: #8d6e63;
            color: white;
            text-decoration: none;
        }
        
        .btn-stats:hover {
            background: #5d4037;
            transform: translateY(-2px);
        }
        
        .badge-success {
            background: #4e8d5e;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }
        
        .badge-completed {
            background: #4e8d5e;
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .table th {
            background: #5d4037;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #f5e6d3;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #3e2723;
            vertical-align: middle;
        }
        
        .table tr:hover { background: #f5f0eb; }
        
        .stats {
            background: linear-gradient(135deg, #5d4037, #4e342e);
            color: #f5e6d3;
            padding: 8px 18px;
            border-radius: 40px;
            display: inline-block;
            margin-top: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #8d6e63;
            font-size: 16px;
        }
        
        .alert-success {
            background: #4e8d5e;
            color: #f5e6d3;
            padding: 12px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            border-left: 4px solid #f5e6d3;
        }
        
        .alert-error {
            background: #c62828;
            color: white;
            padding: 12px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
        }
        
        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .table { font-size: 12px; }
            .table th, .table td { padding: 8px; }
            .today-card h3 { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                <div>
                    <h1>📚 Система учёта библиотеки</h1>
                    <div class="subtitle">Контроль книжного фонда • Учёт читателей • Выдача и возврат</div>
                </div>
                <div style="display: flex; gap: 12px; margin-top: 10px;">
                    @auth
                        <span style="background: rgba(245,230,211,0.2); padding: 8px 16px; border-radius: 40px;">👤 {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: rgba(245,230,211,0.2); color: #f5e6d3; border: none; padding: 8px 16px; border-radius: 40px; cursor: pointer;">🚪 Выйти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" style="background: #f5e6d3; color: #5d4037; padding: 8px 16px; border-radius: 40px; text-decoration: none;">🔐 Войти</a>
                        <a href="{{ route('register') }}" style="background: rgba(245,230,211,0.2); color: #f5e6d3; padding: 8px 16px; border-radius: 40px; text-decoration: none;">📝 Регистрация</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="nav">
            <a href="{{ route('dashboard') }}">📊 Статистика</a>
            <a href="{{ route('books.index') }}">📖 Книги</a>
            <a href="{{ route('readers.index') }}">👥 Читатели</a>
            <a href="{{ route('loans.index') }}">🔄 Выдача книг</a>
            <a href="{{ route('debtors') }}">⚠️ Должники</a>
            <a href="{{ route('librarians.schedule') }}" class="active">👨‍💼 Библиотекари</a>
        </div>

        <div class="content">
            
            @if(isset($todayLibrarian) && $todayLibrarian)
            <div class="today-card">
                <h3>📅 Сегодня {{ date('d.m.Y') }}</h3>
                <p><strong>👨‍💼 Работает:</strong> {{ $todayLibrarian->user->name ?? '-' }}</p>
                <p><strong>⏰ Смена:</strong> {{ \Carbon\Carbon::parse($todayLibrarian->смена_начало)->format('H:i') }} - {{ \Carbon\Carbon::parse($todayLibrarian->смена_конец)->format('H:i') }}</p>
                <p><strong>📞 Телефон:</strong> {{ $todayLibrarian->телефон ?? '-' }}</p>
            </div>
            @endif

            @if(session('успех'))
                <div class="alert-success">{{ session('успех') }}</div>
            @endif

            @if(session('ошибка'))
                <div class="alert-error">{{ session('ошибка') }}</div>
            @endif

            <div class="section-header">
                <h2>👨‍💼 График работы библиотекарей</h2>
            </div>

            @if(isset($librarians) && count($librarians) > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>ФИО</th>
                            <th>Должность</th>
                            <th>Телефон</th>
                            <th>Смена</th>
                            <th>Выходной</th>
                            <th>Статистика</th>
                            <th>Смена сегодня</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($librarians as $lib)
                        @php
                            $hasShiftToday = \App\Models\Shift::where('librarian_id', $lib->id)
                                ->where('дата', \Carbon\Carbon::today()->format('Y-m-d'))
                                ->exists();
                            $shiftToday = \App\Models\Shift::where('librarian_id', $lib->id)
                                ->where('дата', \Carbon\Carbon::today()->format('Y-m-d'))
                                ->first();
                        @endphp
                        <tr>
                            <td>{{ $lib->user->name ?? '-' }}</td>
                            <td>{{ $lib->должность }}</td>
                            <td>{{ $lib->телефон ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($lib->смена_начало)->format('H:i') }} - {{ \Carbon\Carbon::parse($lib->смена_конец)->format('H:i') }}</td>
                            <td>
                                @if($lib->день_недели == 'пн') Понедельник
                                @elseif($lib->день_недели == 'вт') Вторник
                                @elseif($lib->день_недели == 'ср') Среда
                                @elseif($lib->день_недели == 'чт') Четверг
                                @elseif($lib->день_недели == 'пт') Пятница
                                @elseif($lib->день_недели == 'сб') Суббота
                                @else Воскресенье
                                @endif
                            </td>
                            <td><a href="{{ route('librarians.stats', $lib->id) }}" class="btn-sm btn-stats">📊 Статистика</a></td>
                            <td>
                                @if(!$hasShiftToday)
                                    <form method="POST" action="{{ route('librarians.startShift') }}" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="librarian_id" value="{{ $lib->id }}">
                                        <button type="submit" class="btn-sm btn-start">▶️ Начать смену</button>
                                    </form>
                                @else
                                    @if(!$shiftToday->конец)
                                        <form method="POST" action="{{ route('librarians.endShift') }}" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="librarian_id" value="{{ $lib->id }}">
                                            <button type="submit" class="btn-sm btn-end">⏹️ Завершить смену</button>
                                        </form>
                                    @else
                                        <span class="badge-completed">✅ Смена завершена</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="stats">Всего библиотекарей: {{ count($librarians) }}</div>
            @else
                <div class="empty-state">👨‍💼 Пока нет библиотекарей. Добавьте первого!</div>
            @endif
        </div>
    </div>
</body>
</html>
