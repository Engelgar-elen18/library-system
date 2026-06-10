<!DOCTYPE html>
<html>
<head>
    <title>Читатели библиотеки</title>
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
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .section-header h2 { font-size: 24px; color: #3e2723; }
        
        .btn {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: #8d6e63;
            color: #f5e6d3;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .btn-primary:hover {
            background: #5d4037;
            transform: translateY(-2px);
        }
        
        .btn-sm {
            background: #8d6e63;
            color: white;
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 20px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .btn-sm:hover {
            background: #5d4037;
            transform: translateY(-2px);
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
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
            letter-spacing: 0.5px;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #3e2723;
        }
        
        .table tr:hover { background: #f5f0eb; }
        
        .alert-success {
            background: linear-gradient(135deg, #4e8d5e, #3d6b4a);
            color: #f5e6d3;
            padding: 14px 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            border-left: 4px solid #f5e6d3;
        }
        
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
            padding: 60px;
            color: #8d6e63;
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .table { font-size: 12px; }
            .table th, .table td { padding: 8px; }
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
            <a href="{{ route('readers.index') }}" class="active">👥 Читатели</a>
            <a href="{{ route('loans.index') }}">🔄 Выдача книг</a>
            <a href="{{ route('debtors') }}">⚠️ Должники</a>
            <a href="{{ route('librarians.schedule') }}">👨‍💼 Библиотекари</a>
        </div>

        <div class="content">
            <div class="section-header">
                <h2>👥 Список читателей</h2>
                <a href="{{ route('readers.create') }}" class="btn btn-primary">+ Добавить читателя</a>
            </div>

            @if(session('успех'))
                <div class="alert-success">{{ session('успех') }}</div>
            @endif

            @if(count($readers) > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>ФИО</th><th>№ билета</th><th>Телефон</th><th>Email</th><th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($readers as $reader)
                        <tr>
                            <td>{{ $reader->full_name }}</td>
                            <td>{{ $reader->card_number }}</td>
                            <td>{{ $reader->phone ?? '-' }}</td>
                            <td>{{ $reader->email ?? '-' }}</td>
                            <td>
                                <a href="{{ route('readers.show', $reader->id) }}" class="btn-sm">👤 Профиль</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="stats">Всего читателей: {{ count($readers) }}</div>
            @else
                <div class="empty-state">📖 Пока нет читателей. Добавьте первого!</div>
            @endif
        </div>
    </div>
</body>
</html>
