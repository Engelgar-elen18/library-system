<!DOCTYPE html>
<html>
<head>
    <title>Добавить книгу</title>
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
        
        input, select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(141, 110, 99, 0.3);
            border-radius: 30px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }
        
        input:focus, select:focus {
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
        
        .error-list {
            background: rgba(198, 40, 40, 0.1);
            color: #c62828;
            padding: 15px 20px;
            border-radius: 16px;
            margin-top: 25px;
            border-left: 4px solid #c62828;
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
            <a href="{{ route('books.index') }}" class="active">📖 Книги</a>
            <a href="{{ route('readers.index') }}">👥 Читатели</a>
            <a href="{{ route('loans.index') }}">🔄 Выдача книг</a>
            <a href="{{ route('debtors') }}">⚠️ Должники</a>
            <a href="{{ route('librarians.schedule') }}">👨‍💼 Библиотекари</a>
        </div>

        <div class="card">
            <h2>📖 Добавление новой книги</h2>
            <form method="POST" action="{{ route('books.store') }}">
                @csrf
                <div class="form-group">
                    <label>Название <span class="required">*</span></label>
                    <input type="text" name="название" value="{{ old('название') }}" required placeholder="Война и мир">
                </div>
                <div class="form-group">
                    <label>Автор <span class="required">*</span></label>
                    <input type="text" name="автор" value="{{ old('автор') }}" required placeholder="Лев Толстой">
                </div>
                <div class="form-group">
                    <label>Жанр</label>
                    <select name="жанр">
                        <option value="">-- Выберите жанр --</option>
                        <option value="Роман">📖 Роман</option>
                        <option value="Поэзия">📜 Поэзия</option>
                        <option value="Детектив">🔍 Детектив</option>
                        <option value="Фантастика">🚀 Фантастика</option>
                        <option value="Наука">🔬 Наука</option>
                        <option value="Учебник">📚 Учебник</option>
                        <option value="Детская">🧸 Детская</option>
                        <option value="История">🏛️ История</option>
                        <option value="Биография">👤 Биография</option>
                    </select>
                    <div class="info">Выберите жанр из списка</div>
                </div>
                <div class="form-group">
                    <label>Международный стандартный книжный номер (ISBN) <span class="required">*</span></label>
                    <input type="text" name="международный_стандартный_книжный" id="isbn" value="{{ old('международный_стандартный_книжный') }}" required placeholder="978-5-17-123456-7">
                    <div class="info">Формат: XXX-X-XX-XXXXXX-X (тире ставятся автоматически)</div>
                </div>
                <div class="form-group">
                    <label>Год издания <span class="required">*</span></label>
                    <input type="number" name="год" value="{{ old('год') }}" required min="1800" max="2025" placeholder="2024">
                </div>
                <div class="form-group">
                    <label>Количество экземпляров <span class="required">*</span></label>
                    <input type="number" name="экземпляры" value="{{ old('экземпляры', 1) }}" required min="1">
                </div>
                <button type="submit" class="btn btn-primary">💾 Сохранить книгу</button>
                <a href="{{ route('books.index') }}" class="btn-link">← Назад</a>
            </form>
            @if ($errors->any())
                <div class="error-list">
                    <strong>⚠️ Ошибки:</strong>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <script>
        const isbnInput = document.getElementById('isbn');
        if (isbnInput) {
            isbnInput.addEventListener('input', function(e) {
                let value = this.value.replace(/[^0-9]/g, '');
                if (value.length > 3 && value.length <= 4) {
                    this.value = value.substring(0, 3) + '-' + value.substring(3);
                } 
                else if (value.length > 4 && value.length <= 6) {
                    this.value = value.substring(0, 3) + '-' + value.substring(3, 4) + '-' + value.substring(4);
                }
                else if (value.length > 6 && value.length <= 12) {
                    this.value = value.substring(0, 3) + '-' + value.substring(3, 4) + '-' + value.substring(4, 6) + '-' + value.substring(6);
                }
                else if (value.length > 12 && value.length <= 13) {
                    this.value = value.substring(0, 3) + '-' + value.substring(3, 4) + '-' + value.substring(4, 6) + '-' + value.substring(6, 12) + '-' + value.substring(12);
                }
                else if (value.length > 13) {
                    this.value = value.substring(0, 3) + '-' + value.substring(3, 4) + '-' + value.substring(4, 6) + '-' + value.substring(6, 12) + '-' + value.substring(12, 13);
                }
            });
        }
    </script>
</body>
</html>
