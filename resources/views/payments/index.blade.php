<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سجل الدفعات</title>

    <style>
        /* الألوان والهوية البصرية */
        :root {
            --color-primary: #4a785d; /* أخضر زيتوني ناعم */
            --color-accent: #ffc107;  /* لون الأترجة - ذهبي/أصفر */
            --color-background: #fcfcf0; /* بيج فاتح/أبيض نقي */
            --color-text: #333333;
            --color-danger: #c0392b; /* أحمر للحذف */
        }

        body {
            background: var(--color-background); 
            font-family: 'Arial', 'Tahoma', sans-serif;
            direction: rtl;
            color: var(--color-text);
        }
        .container {
            max-width: 800px; 
            margin: 30px auto; 
            background:white; 
            padding:30px; 
            border-radius:15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        /* تم حذف .balance-box لأنه غير مستخدم في هذا الكود */
        
        h2 {
            color: var(--color-primary);
            border-bottom: 3px solid var(--color-accent);
            padding-bottom: 5px;
            margin-bottom: 25px;
            display: inline-block;
        }

        h3 {
            color: var(--color-primary);
            border-right: 4px solid var(--color-accent);
            padding-right: 10px;
            margin-top: 30px;
            margin-bottom: 20px;
        }

        /* تنسيق حقول الإدخال والفورم */
        form input[type="number"], form input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        form input:focus {
            border-color: var(--color-accent);
            outline: none;
        }

        /* زر الإضافة */
        .btn {
            padding:12px 25px; 
            background:var(--color-accent); 
            color:var(--color-text); 
            border-radius:8px; 
            text-decoration:none;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
            margin-top: 10px;
        }
        .btn:hover {
            background: #e6a800;
        }
        
        /* رسالة النجاح */
        .success {
            padding:15px; 
            background:#d1fae5; 
            margin-top:20px;
            margin-bottom:20px; 
            border-radius:8px;
            color: #2c523d;
            border: 1px solid #a7e0c3;
            font-weight: bold;
        }

        /* تنسيق بطاقة الدفعة (بديل الجدول) */
        .invoice {
            background:white; 
            padding:20px; 
            border-radius:15px; 
            margin-bottom:15px; 
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            border-right: 5px solid var(--color-primary); /* شريط جانبي */
        }
        
        .invoice-header {
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            font-size: 1.1em;
            font-weight: bold;
            color: var(--color-primary);
        }

        /* تنسيق الدائرة لرقم الدفعة */
        .payment-number-circle {
            width:35px; 
            height:35px; 
            border-radius:50%; 
            background:var(--color-accent); 
            color:var(--color-text); 
            display:flex; 
            align-items:center; 
            justify-content:center; 
            font-weight:bold;
            font-size: 0.9em;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            flex-shrink: 0;
        }

        .invoice small {
            display: block;
            color: #888;
            margin-bottom: 10px;
        }

        /* تنسيق أزرار الحذف والتعديل داخل البطاقة */
        .action-buttons a, .action-buttons button {
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .action-buttons button, .action-buttons a {
            background-color: var(--color-primary); /* افتراضي للتعديل */
            color: white;
        }
        
        .action-buttons .delete-btn {
            background: var(--color-danger);
        }

        /* تنسيق أزرار التنقل (الرجوع والرئيسية) */
        .navigation-buttons {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 15px;
            flex-direction: row-reverse; 
            justify-content: flex-start;
        }

        .back-btn, .dashboard-btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 1em;
            border: none;
        }

        .back-btn {
            background: #ccc; 
            color: var(--color-text);
        }

        .back-btn:hover {
            background: #bbb;
        }

        .dashboard-btn {
            background: var(--color-primary);
            color: white;
        }

        .dashboard-btn:hover {
            background: #3c624d;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>سجل الدفعات الواردة 📋</h2>
    
    <h3>➕ إضافة دفعة جديدة</h3>
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <input type="number" name="amount" placeholder="أدخل قيمة الدفعة (ل.س)" required>
        <input type="text" name="description" placeholder="تفاصيل الدفعة (اختياري)">
        <button class="btn" type="submit">تسجيل الدفعة</button>
    </form>

    @if(session('success'))
        <div class="success">✅ {{ session('success') }}</div>
    @endif
    
    <h3 style="margin-top:40px;">سجل الدفعات (الأحدث أولاً) 📥</h3>
    
    @foreach($payments->reverse() as $p)
        <div class="invoice">
            <div class="invoice-header">
                <div>
                    {{ $p->description ?? 'بدون تفاصيل' }} | 
                    <span style="color:var(--color-primary); font-size: 1.2em;">{{ $p->amount }} ل.س</span>
                </div>
                <div class="payment-number-circle">{{ $p->payment_number ?? $p->id }}</div>
            </div>

            <small>تاريخ الإنشاء: {{ $p->created_at->format('Y-m-d / H:i') }}</small>

            <div class="action-buttons" style="margin-top: 10px; display:flex; gap:10px;">
                <a href="{{ route('payments.edit', $p->id) }}" class="edit-btn">✏️ تعديل</a>
                
                <form action="{{ route('payments.delete', $p->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من حذف الدفعة؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">🗑 حذف</button>
                </form>
            </div>
        </div>
    @endforeach

    <div class="navigation-buttons">
        <a href="{{ route('dashboard') }}" class="dashboard-btn">🏠 الرئيسية</a>
        <button class="back-btn" onclick="history.back()">⬅️ رجوع خطوة</button>
    </div>
</div> 

</body>
</html>