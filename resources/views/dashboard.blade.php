<!DOCTYPE html>
<html>
<head>
    <title>Статистика библиотеки</title>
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
            50% { transform: scale(1.03); }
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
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
        
        .section-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .section-card h3 {
            color: #5d4037;
            margin-bottom: 20px;
            font-size: 20px;
            border-left: 4px solid #8d6e63;
            padding-left: 15px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th {
            background: #f5f0eb;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #5d4037;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e0e0e0;
            color: #3e2723;
        }
        
        .badge {
            background: #8d6e63;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #8d6e63;
        }
        
        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .stats-grid { grid-template-columns: 1fr; }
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
            <a href="{{ route('dashboard') }}" class="active">📊 Статистика</a>
            <a href="{{ route('books.index') }}">📖 Книги</a>
            <a href="{{ route('readers.index') }}">👥 Читатели</a>
            <a href="{{ route('loans.index') }}">🔄 Выдача книг</a>
            <a href="{{ route('debtors') }}">⚠️ Должники</a>
            <a href="{{ route('librarians.schedule') }}">👨‍💼 Библиотекари</a>
        </div>

        <div class="content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">{{ $totalBooks ?? 0 }}</div>
                    <div class="stat-label">📚 Всего книг</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $totalReaders ?? 0 }}</div>
                    <div class="stat-label">👥 Читателей</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $booksOnHand ?? 0 }}</div>
                    <div class="stat-label">📖 Книг на руках</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $debtors ?? 0 }}</div>
                    <div class="stat-label">⚠️ Должников</div>
                </div>
            </div>

            <div class="section-card">
                <h3>🔥 Популярные книги (топ 5)</h3>
                @if(isset($popularBooks) && count($popularBooks) > 0)
                    <table class="table">
                        <thead><tr><th>Книга</th><th>Автор</th><th>Выдач</th></tr></thead>
                        <tbody>
                            @foreach($popularBooks as $item)
                            <tr>
                                <td>{{ $item->book->название ?? '-' }}</td>
                                <td>{{ $item->book->автор ?? '-' }}</td>
                                <td><span class="badge">{{ $item->total }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">Нет данных о выдачах</div>
                @endif
            </div>

            <div class="section-card">
                <h3>📭 Книги, которые не брали</h3>
                @if(isset($unpopularBooks) && count($unpopularBooks) > 0)
                    <table class="table">
                        <thead><tr><th>Книга</th><th>Автор</th><th>Год</th></tr></thead>
                        <tbody>
                            @foreach($unpopularBooks as $book)
                            <tr><td>{{ $book->название }}</td><td>{{ $book->автор }}</td><td>{{ $book->год }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">✅ Все книги пользовались спросом!</div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
