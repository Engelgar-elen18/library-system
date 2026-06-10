<!DOCTYPE html>
<html>
<head>
    <title>Статистика библиотекаря</title>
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
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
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
        h1 { font-size: 28px; font-weight: 600; letter-spacing: -0.3px; }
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
            backdrop-filter: blur(5px);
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
            backdrop-filter: blur(5px);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin: 35px 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #5d4037, #4e342e);
            color: #f5e6d3;
            padding: 28px;
            border-radius: 24px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .stat-number {
            font-size: 42px;
            font-weight: 700;
            animation: pulse 2s ease infinite;
        }
        
        .stat-label { margin-top: 12px; opacity: 0.9; font-size: 14px; letter-spacing: 0.5px; }
        
        .info-card {
            background: rgba(93, 64, 55, 0.15);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 30px;
            border: 1px solid rgba(93, 64, 55, 0.3);
        }
        
        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid rgba(93, 64, 55, 0.2);
        }
        
        .info-label { width: 160px; font-weight: 600; color: #5d4037; }
        
        .today-shift {
            background: linear-gradient(135deg, #4e8d5e, #3d6b4a);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 30px;
            border-left: 5px solid #f5e6d3;
            color: #f5e6d3;
        }
        
        .btn-success {
            background: #4e8d5e;
            color: #f5e6d3;
            border: none;
            padding: 12px 28px;
            border-radius: 40px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            background: #3d6b4a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-danger {
            background: #c62828;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: #b71c1c;
            transform: translateY(-2px);
        }
        
        .btn-back {
            background: #8d6e63;
            color: #f5e6d3;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background: #5d4037;
            transform: translateY(-2px);
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
        }
        
        .table th {
            background: #5d4037;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #f5e6d3;
            font-size: 13px;
            text-transform: uppercase;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #3e2723;
        }
        
        .table tr:hover { background: #f5f0eb; }
        
        .badge {
            background: #4e8d5e;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }
        
        h2, h3 { color: #3e2723; margin-bottom: 15px; }
        
        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .stats-grid { grid-template-columns: 1fr; }
            .info-row { flex-direction: column; }
            .info-label { width: 100%; margin-bottom: 5px; }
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
            <h2>📊 Статистика библиотекаря</h2>
            <h3>{{ $librarian->user->name ?? '-' }}</h3>

            <div class="info-card">
                <div class="info-row"><span class="info-label">Должность:</span><span>{{ $librarian->должность }}</span></div>
                <div class="info-row"><span class="info-label">Телефон:</span><span>{{ $librarian->телефон ?? '-' }}</span></div>
                <div class="info-row"><span class="info-label">График:</span><span>{{ \Carbon\Carbon::parse($librarian->смена_начало)->format('H:i') }} - {{ \Carbon\Carbon::parse($librarian->смена_конец)->format('H:i') }}</span></div>
                <div class="info-row"><span class="info-label">Выходной:</span><span>
                    @if($librarian->день_недели == 'пн') Понедельник
                    @elseif($librarian->день_недели == 'вт') Вторник
                    @elseif($librarian->день_недели == 'ср') Среда
                    @elseif($librarian->день_недели == 'чт') Четверг
                    @elseif($librarian->день_недели == 'пт') Пятница
                    @elseif($librarian->день_недели == 'сб') Суббота
                    @else Воскресенье
                    @endif
                </span></div>
            </div>

            @if(isset($todayShift) && $todayShift)
            <div class="today-shift">
                <h3>📅 Сегодняшняя смена ({{ $todayShift->дата }})</h3>
                <p>Начало: {{ \Carbon\Carbon::parse($todayShift->начало)->format('H:i') }}</p>
                @if($todayShift->конец)
                    <p>Конец: {{ \Carbon\Carbon::parse($todayShift->конец)->format('H:i') }}</p>
                    <p>Статус: <span class="badge">✅ Завершена</span></p>
                @else
                    <p>Статус: 🔄 В процессе</p>
                    <form method="POST" action="{{ route('librarians.endShift') }}" style="margin-top: 15px;">
                        @csrf
                        <input type="hidden" name="librarian_id" value="{{ $librarian->id }}">
                        <button type="submit" class="btn-danger">⏹️ Завершить смену</button>
                    </form>
                @endif
                <p>Обслужено: {{ $todayShift->обслужено_читателей }} читателей</p>
                <p>Выдано: {{ $todayShift->выдано_книг }} книг</p>
                <p>Принято: {{ $todayShift->принято_книг }} книг</p>
            </div>
            @else
            <div style="background: rgba(93,64,55,0.15); border-radius: 20px; padding: 22px; margin-bottom: 30px; text-align: center;">
                <p>⏰ Смена сегодня ещё не начата</p>
                <form method="POST" action="{{ route('librarians.startShift') }}" style="margin-top: 15px;">
                    @csrf
                    <input type="hidden" name="librarian_id" value="{{ $librarian->id }}">
                    <button type="submit" class="btn-success">▶️ Начать смену</button>
                </form>
            </div>
            @endif

            <div class="stats-grid">
                <div class="stat-card"><div class="stat-number">{{ $totalShifts ?? 0 }}</div><div class="stat-label">Смен проведено</div></div>
                <div class="stat-card"><div class="stat-number">{{ $totalServed ?? 0 }}</div><div class="stat-label">Обслужено читателей</div></div>
                <div class="stat-card"><div class="stat-number">{{ $totalIssued ?? 0 }}</div><div class="stat-label">Выдано книг</div></div>
                <div class="stat-card"><div class="stat-number">{{ $totalReturned ?? 0 }}</div><div class="stat-label">Принято книг</div></div>
            </div>

            <h3>📋 История смен</h3>
            @if(count($shifts) > 0)
                <table class="table">
                    <thead><tr><th>Дата</th><th>Начало</th><th>Конец</th><th>Читателей</th><th>Выдано</th><th>Принято</th></tr></thead>
                    <tbody>
                        @foreach($shifts as $shift)
                        <tr>
                            <td>{{ $shift->дата }}</td>
                            <td>{{ \Carbon\Carbon::parse($shift->начало)->format('H:i') }}</td>
                            <td>{{ $shift->конец ? \Carbon\Carbon::parse($shift->конец)->format('H:i') : '—' }}</td>
                            <td>{{ $shift->обслужено_читателей }}</td>
                            <td>{{ $shift->выдано_книг }}</td>
                            <td>{{ $shift->принято_книг }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="background:#f5f0eb; border-radius:20px; padding:40px; text-align:center;">📋 Нет записей о сменах</div>
            @endif

            <a href="{{ route('librarians.schedule') }}" class="btn-back">← Назад к списку</a>
        </div>
    </div>
</body>
</html>

