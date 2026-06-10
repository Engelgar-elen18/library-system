<!DOCTYPE html>
<html>
<head>
    <title>Картотека читателя</title>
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
        
        .info-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .info-card h2 {
            color: #5d4037;
            margin-bottom: 20px;
            font-size: 22px;
            border-left: 4px solid #8d6e63;
            padding-left: 15px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid rgba(141, 110, 99, 0.2);
        }
        
        .info-label {
            font-weight: 600;
            color: #8d6e63;
            display: inline-block;
            width: 140px;
        }
        
        .info-value {
            color: #3e2723;
        }
        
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
            font-size: 18px;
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
            font-size: 13px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e0e0e0;
            color: #3e2723;
            font-size: 14px;
        }
        
        .table tr:hover { background: #f5f0eb; }
        
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }
        
        .badge-danger { background: #c62828; color: white; }
        .badge-success { background: #4e8d5e; color: white; }
        .badge-warning { background: #e6a017; color: white; }
        
        .btn-back {
            background: #8d6e63;
            color: #f5e6d3;
            padding: 12px 28px;
            border-radius: 40px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .btn-back:hover {
            background: #5d4037;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #8d6e63;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .info-grid { grid-template-columns: 1fr; }
            .info-label { width: 120px; }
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
            <div class="info-card">
                <h2>👤 Картотека читателя</h2>
                <div class="info-grid">
                    <div class="info-item"><span class="info-label">ФИО:</span><span class="info-value">{{ $reader->full_name }}</span></div>
                    <div class="info-item"><span class="info-label">Номер билета:</span><span class="info-value">{{ $reader->card_number }}</span></div>
                    <div class="info-item"><span class="info-label">Телефон:</span><span class="info-value">{{ $reader->phone ?? '-' }}</span></div>
                    <div class="info-item"><span class="info-label">Email:</span><span class="info-value">{{ $reader->email ?? '-' }}</span></div>
                </div>
            </div>

            <div class="section-card">
                <h3>📖 Текущие долги</h3>
                @php $hasDebts = false; @endphp
                @foreach($loans as $loan)
                    @if(!$loan->фактическая_дата_возврата)
                        @php $hasDebts = true; @endphp
                    @endif
                @endforeach
                
                @if($hasDebts)
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Книга</th><th>Дата выдачи</th><th>Срок возврата</th><th>Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loans as $loan)
                                @if(!$loan->фактическая_дата_возврата)
                                <tr>
                                    <td>{{ $loan->book->название ?? '-' }}</td>
                                    <td>{{ $loan->дата_выдачи }}</td>
                                    <td>{{ $loan->плановый_срок_возврата }}</td>
                                    <td>
                                        @if($loan->просрочка)
                                            <span class="badge badge-danger">⚠️ Просрочка</span>
                                        @else
                                            <span class="badge badge-warning">📖 На руках</span>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">✅ Нет долгов</div>
                @endif
            </div>

            <div class="section-card">
                <h3>📚 История выдач</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Книга</th><th>Дата выдачи</th><th>Срок возврата</th><th>Дата возврата</th><th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loans as $loan)
                        <tr>
                            <td>{{ $loan->book->название ?? '-' }}</td>
                            <td>{{ $loan->дата_выдачи }}</td>
                            <td>{{ $loan->плановый_срок_возврата }}</td>
                            <td>{{ $loan->фактическая_дата_возврата ?? 'не возвращена' }}</td>
                            <td>
                                @if($loan->фактическая_дата_возврата)
                                    <span class="badge badge-success">✅ Возвращена</span>
                                @elseif($loan->просрочка)
                                    <span class="badge badge-danger">⚠️ Просрочка</span>
                                @else
                                    <span class="badge badge-warning">📖 На руках</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 30px;">
                <a href="{{ route('readers.index') }}" class="btn-back">← Назад к списку читателей</a>
            </div>
        </div>
    </div>
</body>
</html>

