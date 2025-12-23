<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سجل الفواتير</title>

    <style>
        /* ========================================= */
        /* الهوية البصرية (بدون تغيير) */
        /* ========================================= */
        :root {
            --color-primary: #4a785d; 
            --color-accent: #ffc107;  
            --color-background: #fcfcf0; 
            --color-text: #333333;
            --color-danger: #c0392b; 
            --color-success: #d1fae5;
            --header-height: 70px; /* ارتفاع الشريط العلوي */
        }

        body {
            font-family: 'Arial', 'Tahoma', sans-serif; 
            background: var(--color-background); 
            direction: rtl;
            color: var(--color-text);
            margin: 0;
            padding-bottom: 30px;
        }

        /* ========================================= */
        /* الشريط العلوي الثابت */
        /* ========================================= */
        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: var(--header-height);
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            box-sizing: border-box;
            z-index: 1000;
            border-bottom: 3px solid var(--color-primary);
        }

        .top-bar h3 {
            margin: 0;
            color: var(--color-primary);
            font-size: 1.5em;
        }

        .nav-group {
            display: flex;
            gap: 10px;
        }

        .nav-btn {
            padding: 10px 18px; 
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            font-size: 0.9em;
            border: none;
            color: white;
        }
        .nav-btn:hover {
            transform: translateY(-2px);
        }

        .btn-home { background: var(--color-primary); }
        .btn-home:hover { background: #3c624d; }

        .btn-back { background: #888; }
        .btn-back:hover { background: #666; }
        
        /* ========================================= */
        /* الحاوية الرئيسية (UI Design) */
        /* ========================================= */
        .container {
            max-width: 800px; 
            /* تعويض مساحة الشريط الثابت */
            margin: calc(var(--header-height) + 40px) auto 40px auto; 
        }
        
        h2 {
             color: var(--color-primary);
             font-size: 2.2em;
             border-bottom: 3px solid var(--color-accent);
             padding-bottom: 5px;
             margin-bottom: 25px;
             display: inline-block;
        }
        
        /* زر الإضافة الرئيسي */
        a.btn {
            display: inline-block;
            padding: 12px 25px; 
            background: var(--color-accent); /* تغيير لون زر الإضافة للأترجة */
            color: var(--color-text); 
            border-radius: 10px; 
            text-decoration: none;
            margin-bottom: 30px;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
            border: none;
            box-shadow: 0 4px 10px rgba(255, 193, 7, 0.4);
        }
        a.btn:hover {
            background: #e6a800;
            transform: translateY(-2px);
        }


        /* ========================================= */
        /* تنسيق بطاقة الفاتورة (Invoice Card) */
        /* ========================================= */
        .invoice {
            background: white; 
            padding: 25px; /* تباعد داخلي أكبر */
            border-radius: 18px; /* حواف أكثر استدارة */
            margin-bottom: 30px; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-right: 6px solid var(--color-primary); /* شريط جانبي بلون الأساسي */
            position: relative; 
            transition: all 0.3s;
        }
        
        .invoice:hover {
             box-shadow: 0 10px 25px rgba(0,0,0,0.15);
             transform: translateY(-3px);
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center; /* محاذاة في المنتصف عمودياً */
            margin-bottom: 15px;
            border-bottom: 1px dashed #eee;
            padding-bottom: 10px;
        }

        .invoice h3 {
            margin: 0;
            color: var(--color-primary);
            font-size: 1.5em;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .invoice-number {
            background: var(--color-accent); /* تغيير لون الدائرة للذهبي */
            color: var(--color-text);
            font-weight: bold;
            border-radius: 50%;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3em;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            flex-shrink: 0; 
        }
        
        .invoice small {
            color: #888;
            display: block;
            margin-bottom: 15px;
        }
        
        .total-amount-display {
             color: var(--color-danger);
             font-size: 1.2em;
             font-weight: bold;
             padding: 5px 10px;
             background: #ffe3e3;
             border-radius: 6px;
        }

        /* ========================================= */
        /* تنسيق جدول البنود */
        /* ========================================= */
        table {
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
            background: #fafafa;
            border-radius: 10px;
            overflow: hidden; 
        }
        table th, table td {
            padding: 12px; 
            border-bottom: 1px solid #e0e0e0;
            text-align: right;
        }
        th {
            background: var(--color-primary);
            color: white;
            font-weight: bold;
        }
        tr:last-child td {
            border-bottom: none;
        }
        
        /* ========================================= */
        /* تنسيق رسالة النجاح */
        /* ========================================= */
        .success {
            padding: 15px; 
            background: var(--color-success); 
            margin-bottom: 20px; 
            border-radius: 8px;
            color: #2c523d;
            border: 1px solid #a7e0c3;
            font-weight: bold;
        }

        /* تنسيق أزرار الإجراءات داخل الفاتورة */
        .action-buttons {
            margin-top: 20px !important;
        }
        .action-buttons a, .action-buttons button {
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        .action-buttons a:hover, .action-buttons button:hover {
            opacity: 0.9;
        }

        .delete-btn {
            background: var(--color-danger);
            color: white;
        }

        .edit-btn {
            background: var(--color-primary);
            color: white;
        }
        
    </style>
</head>
<body>

<div class="top-bar">
    <h3>سجل المصروفات (الفواتير) 🧾</h3>
    <div class="nav-group">
        <button class="nav-btn btn-back" onclick="history.back()">⬅️ رجوع</button>
        <a href="{{ route('dashboard') }}" class="nav-btn btn-home">🏠 الرئيسية</a>
    </div>
</div>

<div class="container">
    <h2>سجل المصروفات (الفواتير) 📋</h2>
    <a href="{{ route('invoices.create') }}" class="btn">➕ إنشاء فاتورة جديدة</a>

    @if(session('success'))
        <div class="success">✅ {{ session('success') }}</div>
    @endif

    @foreach($invoices->reverse() as $inv)
        <div class="invoice">
            <div class="invoice-header">
                <div class="invoice-number">{{ $inv->invoice_number ?? $inv->id }}</div>
                <h3>
                    {{ $inv->title }} 
                    <span class="total-amount-display">
                        الإجمالي: {{ number_format($inv->total_amount) }} ل.س
                    </span>
                </h3>
            </div>

            <small>تاريخ الإنشاء: {{ $inv->created_at->format('Y-m-d / H:i') }}</small>

            <table>
                <tr>
                    <th>العنصر</th>
                    <th>المبلغ (ل.س)</th>
                </tr>
                @foreach($inv->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ number_format($item->amount) }}</td>
                </tr>
                @endforeach
            </table>

            <div class="action-buttons" style="margin-top: 15px; display:flex; gap:10px;">
                <a href="{{ route('invoices.edit', $inv->id) }}" class="edit-btn">✏️ تعديل</a>
                
                <form action="{{ route('invoices.delete', $inv->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من حذف الفاتورة؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">🗑 حذف</button>
                </form>
            </div>
        </div>
    @endforeach

    </div> 
</body>
</html>