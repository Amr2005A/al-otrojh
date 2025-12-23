<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الدفعة</title>

    <style>
        /* ========================================= */
        /* الهوية البصرية لمشروع الأترجة */
        /* ========================================= */
        :root {
            --color-primary: #4a785d; 
            --color-accent: #ffc107;  
            --color-background: #fcfcf0; 
            --color-text: #333333;
            --header-height: 70px; /* ارتفاع الشريط العلوي */
        }

        body {
            background: var(--color-background); 
            font-family: 'Arial', 'Tahoma', sans-serif;
            direction: rtl;
            color: var(--color-text);
            margin: 0; /* إزالة الهوامش الافتراضية ليعمل التثبيت بشكل صحيح */
            padding-bottom: 20px;
        }

        /* ========================================= */
        /* الشريط العلوي الثابت (Sticky Header) */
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
            box-sizing: border-box; /* لضمان عدم تجاوز العرض */
            z-index: 1000; /* لضمان ظهوره فوق كل العناصر */
            border-bottom: 3px solid var(--color-primary);
        }

        .top-bar h3 {
            margin: 0;
            color: var(--color-primary);
        }

        .dashboard-btn {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 0.9em;
            border: none;
            background: var(--color-primary); 
            color: white;
        }

        .dashboard-btn:hover {
            background: #3c624d;
        }

        /* ========================================= */
        /* الحاوية الرئيسية */
        /* ========================================= */
        .container {
            max-width: 600px; 
            /* إضافة هامش علوي لتعويض مساحة الشريط الثابت */
            margin: calc(var(--header-height) + 50px) auto 50px auto; 
            background: white; 
            padding: 35px; 
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-top: 5px solid var(--color-accent); /* تغييرنا اللون هنا للتنويع */
        }

        h2 {
            color: var(--color-primary);
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 5px;
            margin-bottom: 30px;
            display: inline-block;
            font-size: 1.8em;
        }

        /* تنسيق حقول الإدخال */
        form input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-sizing: border-box;
            transition: border-color 0.3s;
            font-size: 1.1em;
        }
        form input:focus {
            border-color: var(--color-accent);
            outline: none;
        }

        .btn {
            padding: 12px 25px; 
            background: var(--color-accent); 
            color: var(--color-text); 
            border-radius: 8px; 
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
            transition: background 0.3s;
            width: 100%; /* جعل الزر بعرض كامل */
            font-size: 1.1em;
        }
        .btn:hover {
            background: #e6a800;
        }

    </style>
</head>
<body>

<div class="top-bar">
    <h3>تعديل الدفعة</h3>
    <a href="{{ route('payments.index') }}" class="dashboard-btn">⬅️ رجوع لسجل الدفعات</a>
</div>

<div class="container">
    <h2>تعديل بيانات الدفعة (#{{ $payment->payment_number }}) ✏️</h2>

    <form id="editForm" action="{{ route('payments.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label for="amountFormatted">قيمة الدفعة (ل.س):</label>
        <input 
            type="text" 
            id="amountFormatted" 
            value="{{ number_format($payment->amount) }}" 
            placeholder="مثال: 1,500,000" 
            required
            onkeyup="formatNumber(this)"
        >

        <input type="hidden" name="amount" id="amountReal" value="{{ $payment->amount }}">

        <label for="description">التفاصيل:</label>
        <input type="text" name="description" value="{{ $payment->description }}" placeholder="تفاصيل الدفعة (اختياري)">
        
        <button class="btn" type="submit">حفظ التعديلات</button>
    </form>
</div>

<script>
    // دالة لتنسيق الرقم وإضافة الفواصل أثناء الكتابة
    function formatNumber(input) {
        // إزالة أي شيء ليس رقماً
        let value = input.value.replace(/[^0-9]/g, '');
        
        // تخزين القيمة الحقيقية في الحقل المخفي
        document.getElementById('amountReal').value = value;

        // إضافة الفواصل للعرض فقط
        if (value) {
            input.value = new Intl.NumberFormat('en-US').format(value);
        } else {
            input.value = '';
        }
    }

    // التأكد عند إرسال الفورم أن القيمة المخفية محدثة
    document.getElementById('editForm').addEventListener('submit', function(e) {
        let visibleInput = document.getElementById('amountFormatted').value;
        // تنظيف الفواصل مرة أخيرة للتأكيد
        let cleanNumber = visibleInput.replace(/,/g, ''); 
        document.getElementById('amountReal').value = cleanNumber;
    });
</script>

</body>
</html>