<!DOCTYPE html>
<html>
<head>
    <title>Регистрация</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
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
        
        .card {
            background: rgba(245, 230, 211, 0.95);
            border-radius: 32px;
            padding: 45px 40px;
            width: 520px;
            max-width: 100%;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: fadeInUp 0.6s ease;
        }
        
        h1 {
            font-size: 32px;
            color: #3e2723;
            margin-bottom: 10px;
            text-align: center;
            font-weight: 600;
        }
        
        .subtitle {
            text-align: center;
            color: #8d6e63;
            margin-bottom: 35px;
            font-size: 14px;
        }
        
        .form-group { margin-bottom: 22px; }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #3e2723;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(141, 110, 99, 0.3);
            border-radius: 30px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
        }
        
        input:focus {
            outline: none;
            border-color: #8d6e63;
            box-shadow: 0 0 0 3px rgba(141, 110, 99, 0.2);
        }
        
        .row {
            display: flex;
            gap: 20px;
        }
        
        .row .form-group { flex: 1; }
        
        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            background: #8d6e63;
            color: #f5e6d3;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #5d4037;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
        }
        
        .footer a {
            color: #8d6e63;
            text-decoration: none;
            font-weight: 500;
        }
        
        .footer a:hover {
            text-decoration: underline;
            color: #5d4037;
        }
        
        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 6px;
        }
        
        @media (max-width: 550px) {
            .card { padding: 30px 25px; }
            .row { flex-direction: column; gap: 0; }
            h1 { font-size: 28px; }
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>📝 Регистрация</h1>
        <div class="subtitle">Создайте аккаунт библиотекаря</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Имя</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Иван Петров">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="library@example.ru">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label>Подтверждение</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••">
                </div>
            </div>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn">Зарегистрироваться</button>

            <div class="footer">
                <a href="{{ route('login') }}">🔐 Уже есть аккаунт? Войти</a>
            </div>
        </form>
    </div>
</body>
</html>
