<!DOCTYPE html>
<html>
<head>
    <title>Библиотечная система</title>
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
            50% { transform: scale(1.05); }
        }
        
        .header {
            background: rgba(62, 39, 35, 0.85);
            backdrop-filter: blur(12px);
            color: #f5e6d3;
            padding: 50px 0;
            border-bottom: 1px solid rgba(245, 230, 211, 0.2);
            animation: fadeInUp 0.6s ease;
        }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 0 30px; text-align: center; }
        h1 { font-size: 48px; font-weight: 600; margin-bottom: 20px; letter-spacing: -0.5px; }
        .subtitle { font-size: 18px; opacity: 0.9; margin-bottom: 40px; }
        
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 16px;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: #8d6e63;
            color: #f5e6d3;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .btn-primary:hover {
            background: #5d4037;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .btn-outline {
            background: rgba(245, 230, 211, 0.15);
            color: #f5e6d3;
            backdrop-filter: blur(5px);
        }
        
        .btn-outline:hover {
            background: rgba(245, 230, 211, 0.3);
            transform: translateY(-3px);
        }
        
        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 70px;
            flex-wrap: wrap;
            animation: fadeInUp 0.9s ease;
        }
        
        .feature-card {
            background: rgba(245, 230, 211, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 35px 30px;
            width: 260px;
            color: #f5e6d3;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(245, 230, 211, 0.15);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(245, 230, 211, 0.2);
            border-color: rgba(245, 230, 211, 0.3);
        }
        
        .feature-icon { font-size: 48px; margin-bottom: 20px; display: block; }
        .feature-card h3 { font-size: 20px; margin-bottom: 12px; }
        .feature-card p { font-size: 14px; opacity: 0.8; line-height: 1.5; }
        
        footer {
            text-align: center;
            padding: 30px;
            color: rgba(245, 230, 211, 0.5);
            font-size: 13px;
        }
        
        @media (max-width: 768px) {
            h1 { font-size: 32px; }
            .container { padding: 0 20px; }
            .feature-card { width: 100%; max-width: 280px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>📚 Библиотечная система</h1>
            <div class="subtitle">Учёт книг • Читателей • Выдача и возврат</div>
            <div class="btn-group">
                @auth
                    <a href="{{ route('books.index') }}" class="btn btn-primary">📖 Перейти к книгам</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline">🚪 Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">🔐 Войти</a>
                    <a href="{{ route('register') }}" class="btn btn-outline">📝 Регистрация</a>
                @endauth
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="features">
            <div class="feature-card">
                <span class="feature-icon">📖</span>
                <h3>Книги</h3>
                <p>Управление книжным фондом</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">👥</span>
                <h3>Читатели</h3>
                <p>Регистрация и учёт читателей</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🔄</span>
                <h3>Выдача</h3>
                <p>Выдача и возврат книг</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">⚠️</span>
                <h3>Должники</h3>
                <p>Контроль просроченных книг</p>
            </div>
        </div>
    </div>
    
    <footer>
        <p>© 2026 Система учёта библиотеки</p>
    </footer>
</body>
</html>
