<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <style>
        /* الألوان والهوية البصرية */
        :root {
            --color-primary: #4a785d; /* أخضر زيتوني ناعم */
            --color-accent: #ffc107;  /* لون الأترجة - ذهبي/أصفر */
            --color-background: #fcfcf0; /* بيج فاتح/أبيض نقي */
            --color-text: #333333;
        }

        body {
            font-family: 'Arial', 'Tahoma', sans-serif;
            background: var(--color-background);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            direction: rtl;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
        }
        h2 {
            color: var(--color-primary);
            margin-bottom: 25px;
            font-size: 1.8em;
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 5px;
            display: inline-block;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-sizing: border-box; /* لتضمين الحاشية والحدود في العرض */
            transition: border-color 0.3s;
        }
        input:focus {
            border-color: var(--color-accent);
            outline: none;
        }
        .btn {
            padding: 12px;
            width: 100%;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #3c624d;
        }
        .error {
            color: #c0392b;
            background: #fbe6e4;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c0392b;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>تسجيل الدخول 🔐</h2>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.check') }}" method="POST">
        @csrf
        <input type="password" name="password" placeholder="كلمة السر" required>
        <button type="submit" class="btn">دخول</button>
    </form>
</div>
</body>
</html>