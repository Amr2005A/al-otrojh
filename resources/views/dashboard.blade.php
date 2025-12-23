<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | مشروع الأترجة</title>

    <style>
        /* الألوان والهوية البصرية لمشروع الأترجة */
        :root {
            --color-primary: #4a785d; /* أخضر زيتوني ناعم */
            --color-primary-dark: #3c624d; 
            --color-accent: #ffc107;  /* لون الأترجة - ذهبي/أصفر */
            --color-accent-dark: #e6a800;
            --color-background: #fcfcf0; /* بيج فاتح/أبيض نقي */
            --color-text: #333333;
            --color-danger: #c0392b; 
        }

        body {
            font-family: 'Arial', 'Tahoma', sans-serif;
            background: var(--color-background);
            margin: 0;
            color: var(--color-text);
            direction: rtl; 
            text-align: right;
        }

        .container {
            max-width: 1200px; /* زيادة قليلة في العرض */
            margin: 40px auto;
            padding: 20px;
        }

        /* تحسين العنوان الرئيسي (Hero) */
        .main-title {
            margin-bottom: 40px;
            text-align: center;
            color: var(--color-primary);
            font-size: 3.2em; 
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1); 
            padding: 10px 0;
        }
        .main-title span {
            color: var(--color-accent);
        }

        h2 {
            font-size: 22px;
            color: var(--color-primary);
        }

        h3 {
             color: var(--color-primary);
             margin-top: 40px;
             padding-right: 15px;
             border-right: 4px solid var(--color-accent);
             display: inline-block;
        }

        /* ========================================= */
        /* بطاقات الإجراءات والرصيد */
        /* ========================================= */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px; /* زيادة المسافة بين البطاقات */
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 18px; /* حواف أكثر استدارة */
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1); /* انتقال أكثر سلاسة */
            border-right: 6px solid var(--color-primary); 
            position: relative;
        }
        
        .card::before { /* خط وهمي في أعلى البطاقة */
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to left, var(--color-primary), transparent);
            border-top-right-radius: 18px;
            opacity: 0.1;
        }

        .card:hover {
            transform: translateY(-8px); /* رفع أكبر */
            box-shadow: 0 12px 25px rgba(0,0,0,0.2); 
        }

        /* بطاقة الرصيد (البطاقة المحورية) */
        .card:nth-child(3) {
            background: linear-gradient(135deg, var(--color-accent), var(--color-accent-dark)); /* تدرج لوني */
            color: white;
            text-align: center;
            border-right: none;
            box-shadow: 0 10px 30px rgba(255,193,7,0.7); 
            transform: scale(1.02); /* جعلها أكبر قليلاً بشكل افتراضي */
        }
        .card:nth-child(3):hover {
            transform: translateY(-8px) scale(1.03);
        }

        .card:nth-child(3) h2, .card:nth-child(3) h1 {
            color: white;
        }
        
        .card:nth-child(3) h1 {
            font-size: 4.2em; /* حجم خط أكبر للرصيد */
            text-shadow: 2px 2px 5px rgba(0,0,0,0.4);
            letter-spacing: 1px;
        }


        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: var(--color-primary);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            margin-top: 15px;
            margin-left: 10px;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .btn:hover {
            background: var(--color-primary-dark); 
            box-shadow: 0 5px 12px rgba(0,0,0,0.2);
        }
        
        /* زر سجل الفواتير بلون الأترجة */
        .card:first-child .btn:last-of-type {
            background: var(--color-accent);
            color: var(--color-text);
        }

        .card:first-child .btn:last-of-type:hover {
            background: var(--color-accent-dark);
            color: var(--color-text);
        }

        /* ========================================= */
        /* تحسين صندوق الإحصائيات */
        /* ========================================= */
        .stats-container {
            margin-top: 50px;
            padding: 30px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            border: 1px solid #f0f0f0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 بطاقات داخلية */
            gap: 20px;
            margin-top: 20px;
        }

        .mini-card {
            background: var(--color-background);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.05); /* ظل داخلي خفيف */
            border-bottom: 4px solid;
        }

        .mini-card p {
            font-size: 1em;
            color: #888;
            margin: 0;
        }

        .mini-card span {
            display: block;
            font-size: 1.8em;
            font-weight: bold;
            margin-top: 5px;
        }

        .mini-card.incomes { border-color: var(--color-primary); }
        .mini-card.expenses { border-color: var(--color-danger); }
        .mini-card.net-balance { 
            border-color: var(--color-accent); 
            background: #fff8e1; /* خلفية صفراء خفيفة */
        }
        .mini-card.net-balance span {
            color: var(--color-accent-dark);
        }


        /* ========================================= */
        /* تنسيق أزرار التنقل السفلية */
        /* ========================================= */
        .footer-actions {
            text-align: center;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px dashed #ddd; /* خط فاصل منقط */
            display: flex;
            justify-content: center;
            gap: 25px;
        }

        .footer-actions button {
            padding: 16px 35px; /* حجم أكبر */
            border-radius: 12px;
            font-size: 1.3em;
            font-weight: bold;
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
            position: relative;
        }
        
        .reports-btn {
            background: var(--color-primary);
            background: linear-gradient(145deg, var(--color-primary), var(--color-primary-dark));
            border: 1px solid var(--color-primary-dark);
        }

        .settings-btn {
            background: var(--color-primary-dark); 
            background: linear-gradient(145deg, #3c624d, #2d4e3e);
            border: 1px solid #2d4e3e;
        }

        .footer-actions button:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
        
        /* أيقونات بسيطة */
        .card h2::before {
            content: '🌿 ';
            color: var(--color-accent);
            font-size: 1.2em;
            margin-left: 5px;
        }
        
        .card:nth-child(3) h2::before {
             content: '🌟 ';
        }

    </style>
</head>
<body>

<div class="container">

    <h1 class="main-title">لوحة التحكم <span>المحاسبية</span> ✨</h1>

    <div class="cards">

        <div class="card">
            <h2>إدارة الفواتير 🧾</h2>
            <p>إنشاء فاتورة جديدة (واردات / مصروفات) أو مراجعة السجل.</p>
            <a href="{{ route('invoices.create') }}" class="btn">إضافة فاتورة جديدة</a>
            <a href="{{ route('invoices.index') }}" class="btn">سجل الفواتير</a>
        </div>

        <div class="card">
            <h2>تسجيل الدفعات 💰</h2>
            <p>تسجيل دفعة واردة أو مصروفة جديدة على الرصيد.</p>
            <a href="{{ route('payments.index') }}" class="btn">سجل الدفعات</a>
        </div>

       <div class="card">
        <h2>الرصيد الحالي 💵</h2>
        <h1>{{ number_format($balance) }} ل.س</h1>
        </div>
    </div>

    <div class="stats-container">
        <h3>إحصائيات الشهر الحالي 📈</h3>
        <div class="stats-grid">
            
            <div class="mini-card incomes">
                <p>إجمالي الواردات</p>
                <span style="color: var(--color-primary);">{{ number_format($monthly_payments) }} ل.س</span>
            </div>
            
            <div class="mini-card expenses">
                <p>إجمالي المصروفات</p>
                 <span style="color: var(--color-danger);">{{ number_format($monthly_invoices) }} ل.س</span>
            </div>

            <div class="mini-card net-balance">
                <p>صافي الرصيد الشهري</p>
                 <span>{{ number_format($monthly_balance) }} ل.س</span>
            </div>

        </div>
    </div>
    
    <div class="footer-actions">
        <a href="{{ route('reports.index') }}">
            <button class="reports-btn">
                📊 تقارير الأداء والمالية
            </button>
        </a>
        <a href="{{ route('settings.index') }}">
            <button class="settings-btn">
                ⚙️ الإعدادات
            </button>
        </a>
    </div>

</div>

</body>
</html>