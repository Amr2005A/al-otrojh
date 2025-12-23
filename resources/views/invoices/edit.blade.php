<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الفاتورة</title>

    <style>
        /* ========================================= */
        /* الهوية البصرية */
        /* ========================================= */
        :root {
            --color-primary: #4a785d; 
            --color-accent: #ffc107;  
            --color-background: #fcfcf0; 
            --color-text: #333333;
            --color-danger: #c0392b; 
            --header-height: 70px;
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
        /* الحاوية الرئيسية */
        /* ========================================= */
        .container {
            max-width: 650px; 
            /* تعويض مساحة الشريط الثابت */
            margin: calc(var(--header-height) + 40px) auto 40px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-top: 8px solid var(--color-accent); /* تغيير اللون للذهبي */
        }
        
        h2 {
            color: var(--color-primary);
            font-size: 2.2em; 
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

        /* تنسيق حقول الإدخال */
        input[type="text"] {
            width: 100%;
            padding: 14px;
            margin: 8px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 1em;
        }
        input:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.2); 
            outline: none;
        }

        /* صندوق العنصر */
        .item-box {
            margin-bottom: 20px; 
            padding: 20px; 
            border: 1px solid #e0e0e0;
            border-radius: 12px; 
            background: #f7f7f7;
            position: relative;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 4px solid var(--color-accent); 
        }
        .item-box input {
            margin: 10px 0;
            padding: 12px;
        }

        /* زر الإضافة (Add Item) */
        .add-item-link {
            display: block; 
            margin-top: 20px; 
            cursor: pointer; 
            color: var(--color-accent); 
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1em;
            transition: color 0.3s;
            text-align: right;
        }
        .add-item-link:hover {
             color: var(--color-primary);
        }

        /* زر الحذف (Remove Item) */
        .remove-item {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--color-danger);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            font-size: 16px;
            line-height: 1;
            padding: 0;
            transition: background 0.3s;
        }
        .remove-item:hover {
            background: #94291e;
        }

        /* زر الحفظ */
        .btn {
            padding: 14px 25px; 
            background: var(--color-primary); 
            color: white; 
            border-radius: 10px; 
            border: none; 
            cursor: pointer;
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
        }
        
        /* إخفاء التنقل السفلي الأصلي لأنه أصبح في الشريط الثابت */
        .navigation-buttons {
            display: none !important; 
        }
    </style>
</head>
<body>

<div class="top-bar">
    <h3>تعديل الفاتورة #{{ $invoice->id }} 📝</h3>
    <div class="nav-group">
        <button class="nav-btn btn-back" onclick="history.back()">⬅️ رجوع</button>
        <a href="{{ route('invoices.index') }}" class="nav-btn btn-home">🏠 سجل الفواتير</a>
    </div>
</div>

<div class="container">
    <h2>تعديل الفاتورة رقم <span style="color:var(--color-accent);">#{{ $invoice->id }}</span> ✏️</h2>

    <form id="editInvoiceForm" action="{{ route('invoices.update', $invoice->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label for="titleInput" style="display:block; margin-bottom:5px;">عنوان الفاتورة:</label>
        <input type="text" id="titleInput" name="title" value="{{ $invoice->title }}" placeholder="عنوان الفاتورة" required>
        
        <h3 style="color: var(--color-primary); margin-top: 25px;">تعديل بنود المصروفات:</h3>

        <div id="items-container">
            @foreach($invoice->items as $index => $item)
            <div class="item-box">
                <input type="text" name="items[{{ $index }}][description]" value="{{ $item->description }}" placeholder="تفاصيل العنصر" required>
                
                <input 
                    type="text" 
                    id="amountFormatted_{{ $index }}" 
                    value="{{ number_format($item->amount) }}" 
                    placeholder="المبلغ (ل.س) - مع فواصل آلاف" 
                    required
                    onkeyup="formatNumber(this, {{ $index }})" 
                >
                <input type="hidden" name="items[{{ $index }}][amount]" id="amountReal_{{ $index }}" value="{{ $item->amount }}">
                
                <button type="button" class="remove-item" onclick="removeItem(this)">x</button>
            </div>
            @endforeach
        </div>

        <span class="add-item-link" onclick="addItem()">+ إضافة عنصر جديد</span>
        <button type="submit" class="btn">💾 حفظ التغييرات</button>
    </form>

    </div>

<script>
// تحديد العداد لضمان عدم تداخل أسماء الحقول الجديدة مع القديمة
let itemIndex = {{ $invoice->items->count() }}; 

// دالة تنسيق الأرقام وإضافة الحقول المخفية
function addItem() {
    const container = document.getElementById('items-container');
    const div = document.createElement('div');
    div.classList.add('item-box');
    
    // يجب تمرير itemIndex للدالة formatNumber بشكل صحيح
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
    //