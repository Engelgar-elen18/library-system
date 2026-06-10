<!DOCTYPE html>
<html>
<head>
    <title>Выдать книгу</title>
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
        
        .card {
            background: rgba(245, 230, 211, 0.95);
            border-radius: 28px;
            padding: 40px;
            margin: 20px 0 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
            animation: fadeInUp 0.8s ease;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .form-group { margin-bottom: 25px; }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #3e2723;
            font-size: 14px;
        }
        
        select, input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(141, 110, 99, 0.3);
            border-radius: 30px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }
        
        select:focus, input:focus {
            outline: none;
            border-color: #8d6e63;
            box-shadow: 0 0 0 3px rgba(141, 110, 99, 0.2);
        }
        
        .btn {
            padding: 12px 28px;
            border-radius: 40px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #8d6e63;
            color: #f5e6d3;
        }
        
        .btn-primary:hover {
            background: #5d4037;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-link {
            background: none;
            color: #8d6e63;
            margin-left: 15px;
            text-decoration: none;
        }
        
        .btn-link:hover {
            color: #5d4037;
            text-decoration: underline;
        }
        
        h2 {
            font-size: 28px;
            color: #3e2723;
            margin-bottom: 30px;
            border-left: 4px solid #8d6e63;
            padding-left: 20px;
        }
        
        .info {
            font-size: 12px;
            color: #8d6e63;
            margin-top: 6px;
        }
        
        .required { color: #c62828; }
        
        @media (max-width: 768px) {
            .container { padding: 0 20px; }
            .card { padding: 25px; }
            h2 { font-size: 24px; }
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
            <a href="{{ route('loans.index') }}" class="active">🔄 Выдача книг</a>
            <a href="{{ route('debtors') }}">⚠️ Должники</a>
            <a href="{{ route('librarians.schedule') }}">👨‍💼 Библиотекари</a>
        </div>

        <div class="card">
            <h2>📖 Выдача книги читателю</h2>
            <form method="POST" action="{{ route('loans.store') }}">
                @csrf
                <div class="form-group">
                    <label>Книга <span class="required">*</span></label>
                    <select name="book_id" required>
                        <option value="">-- Выберите книгу --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->название }} ({{ $book->автор }}) - {{ $book->экземпляры }} экз.
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Читатель <span class="required">*</span></label>
                    <select name="reader_id" required>
                        <option value="">-- Выберите читателя --</option>
                        @foreach($readers as $reader)
                            <option value="{{ $reader->id }}" {{ old('reader_id') == $reader->id ? 'selected' : '' }}>
                                {{ $reader->full_name }} (билет: {{ $reader->card_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Библиотекарь <span class="required">*</span></label>
                    <select name="librarian_id" required>
                        <option value="">-- Выберите библиотекаря --</option>
                        @foreach($librarians as $lib)
                            <option value="{{ $lib->id }}" {{ old('librarian_id') == $lib->id ? 'selected' : '' }}>
                                {{ $lib->user->name }} ({{ $lib->должность }})
                            </option>
                        @endforeach
                    </select>
                    <div class="info">Выберите, кто выдаёт книгу</div>
                </div>
                <div class="form-group">
                    <label>Плановый срок возврата <span class="required">*</span></label>
                    <input type="date" name="плановый_срок_возврата" value="{{ old('плановый_срок_возврата', date('Y-m-d', strtotime('+14 days'))) }}" required>
                    <div class="info">По умолчанию +14 дней от сегодня</div>
                </div>
                <button type="submit" class="btn btn-primary">✅ Выдать книгу</button>
                <a href
