<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختيار فترة التقرير | مشروع الأترجة</title>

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

        /* حاوية الصفحة الكبرى - قد تكون في layouts.app */
        .container {
            max-width: 800px; 
            margin: 40px auto;
            padding: 20px;
        }

        /* ========================================= */
        /* أنماط خاصة بنموذج التقارير (تمت إضافتها) */
        /* ========================================= */

        .form-card {
            /* حاوية شبيهة بالبطاقة */
            background: white;
            padding: 30px;
            border-radius: 18px; 
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            border-right: 6px solid var(--color-primary); 
            position: relative;
        }

        .form-card h2 {
            /* تنسيق عنوان النموذج */
            font-size: 26px;
            color: var(--color-primary);
            padding-bottom: 10px;
            border-bottom: 2px solid var(--color-accent); /* خط فاصل بلون الأترجة */
            margin-bottom: 25px;
            margin-right: 0;
        }

        .form-input {
            /* تنسيق حقول الإدخال */
            width: 100%;
            padding: 12px 15px;
            margin-top: 5px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
            transition: border-color 0.3s, box-shadow 0.3s;
            text-align: right;
            direction: ltr; /* لحقل التاريخ تحديداً */
        }

        .form-input:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(255,193,7,0.4); 
            outline: none;
        }

        .btn-primary-full {
            /* زر الإرسال بحجم كامل */
            display: block; 
            width: 100%;
            text-align: center;
            padding: 15px 20px;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .btn-primary-full:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }

        .error-alert {
            /* تنسيق رسالة الخطأ */
            background: #fef4f4; 
            border: 1px solid var(--color-danger); 
            color: var(--color-danger);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: right;
        }
    </style>
</head>
<body>

{{-- هذا الجزء يمثل كود Blade PHP --}}
@extends('layouts.app')

@section('content')
<div class="container">
    
    {{-- استخدام حاوية شبيهة بالبطاقة (Card) --}}
    <div class="form-card">
        
        {{-- العنوان بنفس تنسيق H2 مع الأيقونة --}}
        <h2>اختيار فترة التقرير 📊</h2>

        {{-- رسالة الخطأ بتنسيق التنبيه --}}
        @if(session('error'))
            <div class="error-alert">
                <strong style="margin-left: 5px;">! خطأ:</strong>
                {{ session('error') }}
            </div>
        @endif

        {{-- النموذج --}}
        <form action="{{ route('reports.show') }}" method="POST">
            @csrf
            
            {{-- حقل من تاريخ --}}
            <div style="margin-bottom: 15px;">
                <label for="from_date" style="display: block; font-weight: bold; color: var(--color-text);">
                    من تاريخ:
                </label>
                <input type="date" name="from" id="from_date" required class="form-input">
            </div>

            {{-- حقل إلى تاريخ --}}
            <div style="margin-bottom: 30px;">
                <label for="to_date" style="display: block; font-weight: bold; color: var(--color-text);">
                    إلى تاريخ:
                </label>
                <input type="date" name="to" id="to_date" required class="form-input">
            </div>

            {{-- زر الإرسال بحجم كامل --}}
            <button type="submit" class="btn-primary-full">
                عرض التقرير
            </button>
        </form>
    </div>
    
</div>
@endsection

</body>
</html>