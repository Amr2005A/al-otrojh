<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء فاتورة</title>

    <style>
        /* ========================================= */
        /* الهوية البصرية (بدون تغيير) */
        /* ========================================= */
        :root {
            --color-primary: #4a785d; 
            --color-accent: #ffc107;
            --color-background: #fcfcf0; 
            --color-text: #333333;
            --header-height: 70px;
        }

        body {
            font-family: 'Arial', 'Tahoma', sans-serif; 
            background: var(--color-background); 
            direction: rtl;
            color: var(--color-text);
            margin: 0; 
        }

        /* ========================================= */
        /* الشريط العلوي الثابت (بدون تغيير) */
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
            font-size: 1.5em; /* تكبير بسيط */
        }

        .nav-group {
            display: flex;
            gap: 10px;
        }

        .nav-btn {
            padding: 10px 18px; /* حجم افضل للأزرار */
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
        /* الحاوية الرئيسية */
        /* ========================================= */
        .container {
            max-width:650px; 
            margin: calc(var(--header-height) + 40px) auto 40px auto; 
            background:white; 
            padding:40px; /* زيادة التباعد الداخلي */
            border-radius:20px; /* حواف أكثر استدارة */
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); /* ظل أوضح */
            border-top: 8px solid var(--color-accent); /* شريط علوي بلون الأترجة */
        }
        
        h2 {
            color: var(--color-primary);
            font-size: 2.2em; /* تكبير العنوان */
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 8px;
            margin-bottom: 30px;
            display: inline-block;
        }

        h3 {
             color: var(--color-primary);
             font-size: 1.4em;
             margin-top: 35px;
             padding-right: 15px;
             border-right: 4px solid var(--color-primary);
             display: inline-block;
        }
        
        input {
            width:100%; 
            padding:14px; /* زيادة حجم الحقول */
            margin:10px 0; 
            border-radius:10px; 
            border:1px solid #ddd;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 1em;
        }
        input:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.2); /* إضافة ظل خفيف عند التركيز */
            outline: none;
        }
        
        .btn {
            padding:14px 25px; 
            background:var(--color-primary); 
            color:white; 
            border-radius:10px; 
            border:none; 
            cursor:pointer;
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 25px;
            transition: background 0.3s, transform 0.2s;
            width: 100%;
            box-shadow: 0 4px 10px rgba(74, 120, 93, 0.3);
        }
        .btn:hover {
             background: #3c624d;
             transform: translateY(-2px);
             box-shadow: 0 6px 15px rgba(74, 120, 93, 0.4);
        }

        /* تنسيق بطاقة بند المصروفات */
        .item-box {
            margin-bottom:20px; 
            padding:20px; 
            border:1px solid #e0e0e0; 
            border-radius:12px; 
            background: #f7f7f7; /* خلفية افتح قليلا */
            position: relative;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 4px solid var(--color-accent); /* شريط جانبي ذهبي */
        }
        
        .add-item {
            display: block; /* جعله يأخذ سطر كامل */
            margin-top:20px; 
            cursor:pointer; 
            color:var(--color-accent); /* لون الأترجة */
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1em;
            transition: color 0.3s;
            text-align: left; /* تغيير اتجاه النص ليظهر الزر في اليسار (بشكل غير ضروري هنا لكن كخيار) */
            float: right; /* وضعه في الطرف الأيسر */
        }
        .add-item:hover {
             color: var(--color-primary);
        }

        .remove-item {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #c0392b;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px; /* حجم أكبر */
            height: 30px;
            cursor: pointer;
            font-size: 16px;
            line-height: 1;
            padding: 0;
            transition: background 0.3s;
        }
        .remove-item:hover {
            background: #a93226;
        }
    </style>
</head>
<body>

<div class="top-bar">
    <h3>إنشاء فاتورة جديدة 📑</h3>
    <div class="nav-group">
        <button class="nav-btn btn-back" onclick="history.back()">⬅️ رجوع</button>
        <a href="{{ route('dashboard') }}" class="nav-btn btn-home">🏠 الرئيسية</a>
    </div>
</div>

<div class="container">
    <h2>إنشاء فاتورة جديدة 📝</h2>

    <form id="invoiceForm" action="{{ route('invoices.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="عنوان الفاتورة/البيان" required>

        <h3>بنود المصروفات:</h3>
        <div id="items-container">
            <div class="item-box">
                <input type="text" name="items[0][description]" placeholder="تفاصيل العنصر (مثال: دفع إيجار شهر سبتمبر)" required>
                
                <input 
                    type="text" 
                    id="amountFormatted_0" 
                    placeholder="المبلغ (ل.س) - مع فواصل آلاف" 
                    required
                    onkeyup="formatNumber(this, 0)" 
                >
                <input type="hidden" name="items[0][amount]" id="amountReal_0">
            </div>
        </div>

        <span class="add-item" onclick="addItem()">+ إضافة عنصر جديد</span>
        <div style="clear: both;"></div> <button class="btn" type="submit">✅ حفظ الفاتورة</button>
    </form>
</div>

<script>
let itemIndex = 1;

// دالة تنسيق الأرقام وإضافة الحقول المخفية
function addItem() {
    const container = document.getElementById('items-container');
    const div = document.createElement('div');
    div.classList.add('item-box');
    div.innerHTML = `
        <input type="text" name="items[${itemIndex}][description]" placeholder="تفاصيل العنصر" required>
        
        <input 
            type="text" 
            id="amountFormatted_${itemIndex}" 
            placeholder="المبلغ (ل.س) - مع فواصل آلاف" 
            required
            onkeyup="formatNumber(this, ${itemIndex})"
        >
        <input type="hidden" name="items[${itemIndex}][amount]" id="amountReal_${itemIndex}">

        <button type="button" class="remove-item" onclick="removeItem(this)">x</button>
    `;
    container.appendChild(div);
    itemIndex++;
}

function removeItem(button) {
    const itemBox = button.parentNode;
    itemBox.remove();
}

// دالة لتنسيق الرقم وإضافة الفواصل أثناء الكتابة
function formatNumber(input, index) {
    let value = input.value.replace(/[^0-9]/g, '');
    document.getElementById(`amountReal_${index}`).value = value;

    if (value) {
        input.value = new Intl.NumberFormat('en-US').format(value);
    } else {
        input.value = '';
    }
}

// التأكد عند إرسال الفورم أن الحقول المخفية محدثة
document.getElementById('invoiceForm').addEventListener('submit', function(e) {
    const itemBoxes = document.querySelectorAll('.item-box');
    
    itemBoxes.forEach((box, index) => {
        const formattedInput = box.querySelector('input[type="text"][id^="amountFormatted_"]');
        if (formattedInput) {
            let visibleValue = formattedInput.value;
            let cleanNumber = visibleValue.replace(/,/g, '');
            const realInput = box.querySelector('input[type="hidden"][id^="amountReal_"]');
            if (realInput) {
                 realInput.value = cleanNumber;
            }
        }
    });
});
</script>

</body>
</html>