@extends('layouts.app')

{{-- تم تفريغ قسم head لضمان تحميل الستايلات مباشرة في body عبر قسم content --}}
@section('head')
@endsection

@section('content')
<style>
    /* ========================================= */
    /* الألوان والهوية البصرية لمشروع الأترجة */
    /* ========================================= */
    :root {
        --color-primary: #4a785d; /* أخضر زيتوني ناعم */
        --color-primary-dark: #3c624d; 
        --color-accent: #ffc107;  /* لون الأترجة - ذهبي/أصفر */
        --color-accent-dark: #e6a800;
        --color-background: #fcfcf0; /* بيج فاتح/أبيض نقي */
        --color-text: #333333;
        --color-danger: #c0392b; 
        --color-success: #2c523d; /* أخضر داكن للواردات */
        --color-success-light: #eaf8ee; /* أخضر فاتح للخلفيات */
    }

    /* تطبيق الخط واتجاه النص على كامل الجسم */
    body {
        font-family: 'Arial', 'Tahoma', sans-serif;
        direction: rtl; 
        text-align: right;
        background-color: var(--color-background);
        color: var(--color-text);
    }

    /* حاوية الصفحة الكبرى */
    .container {
        max-width: 950px; 
        margin: 40px auto;
        background:white; 
        padding:40px; /* تباعد أكبر */
        border-radius:20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    h2 {
        color: var(--color-primary);
        border-bottom: 3px solid var(--color-accent);
        padding-bottom: 8px;
        margin-bottom: 35px;
        display: inline-block;
        font-size: 2.2em;
    }

    /* ========================================= */
    /* 1. ملخص التقرير (Report Summary) */
    /* ========================================= */

    .report-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        padding: 0;
        margin-bottom: 50px;
    }

    .summary-item {
        background: #f8fff6; 
        border: 1px solid #eef;
        padding: 25px; /* تباعد أكبر */
        border-radius: 15px; /* حواف أكثر استدارة */
        text-align: center;
        transition: transform 0.3s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    
    .summary-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }


    .summary-item h3 {
        font-size: 1.2em;
        color: var(--color-text);
        margin: 0 0 10px 0;
        padding: 0;
        border: none;
        display: block;
        font-weight: normal;
    }

    .summary-item span {
        display: block;
        font-size: 2.8em; /* حجم أكبر */
        font-weight: bold;
    }

    /* تخصيص ألوان الأرقام */
    .summary-item.payments span {
        color: var(--color-success);
    }
    .summary-item.invoices span {
        color: var(--color-danger);
    }
    .summary-item.balance {
        background: #fff8e1; 
        border: 1px solid var(--color-accent);
    }
    .summary-item.balance span {
        color: var(--color-accent-dark); 
    }

    /* ========================================= */
    /* 2. بطاقات التفاصيل (الفواتير والدفعات) */
    /* ========================================= */

    /* تنسيق عناوين الأقسام */
    .report-section-title {
        color: var(--color-primary); 
        margin-top: 35px; 
        padding-right: 15px;
        font-size: 2em;
        margin-bottom: 30px;
        border-right: 4px solid; 
    }
    
    .report-section-title.invoices-color {
        border-right-color: var(--color-danger); /* تغيير الخط الأحمر */
    }

    .report-section-title.payments-color {
        border-right-color: var(--color-success); 
        margin-top: 50px; 
    }


    /* تنسيق بطاقة الفاتورة (المصروفات) */
    .invoice-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        padding: 30px;
        border-left: 6px solid var(--color-danger); /* تغيير اللون للDanger */
        transition: all 0.3s;
    }
    
    .invoice-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    /* تنسيق بطاقة الدفعة (الواردات) */
    .payment-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        padding: 30px;
        border-left: 6px solid var(--color-success); 
        transition: all 0.3s;
    }
    
    .payment-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 1px dashed #ddd;
        padding-bottom: 15px;
        margin-bottom: 15px;
    }

    .invoice-card h3, .payment-card h3 {
        margin: 0;
        font-size: 1.6em;
        color: var(--color-primary);
        padding: 0;
        border: none;
        display: inline;
    }

    .invoice-details {
        text-align: left; 
    }
    
    .invoice-number, .payment-number {
        font-size: 1em;
        font-weight: bold;
        color: white;
        background: var(--color-primary-dark);
        padding: 8px 15px;
        border-radius: 10px;
        display: inline-block;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .invoice-amount, .payment-amount {
        font-size: 2em; /* حجم أكبر */
        font-weight: bold;
        margin-top: 15px;
        display: block;
    }

    .invoice-amount {
        color:var(--color-danger);
    }
    
    .payment-amount {
        color:var(--color-success);
    }


    /* تنسيق الجدول */
    .invoice-card table, .payment-card table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0; 
        font-size: 1em;
        text-align: right;
        border: 1px solid #eee;
        border-radius: 10px;
        overflow: hidden;
    }

    .invoice-card th {
        background: #eef3f1; 
        color: var(--color-primary-dark);
        padding: 14px 15px;
        font-weight: bold;
        border-bottom: 2px solid var(--color-primary);
        text-align: right;
    }
    
    .payment-card th {
        background: var(--color-success-light); 
        color: var(--color-success);
        padding: 14px 15px;
        font-weight: bold;
        border-bottom: 2px solid var(--color-success);
        text-align: right;
    }

    .invoice-card td, .payment-card td {
        padding: 12px 15px;
        border-bottom: 1px solid #f0f0f0;
        background: #ffffff;
    }

    .invoice-card tbody tr:last-child td, .payment-card tbody tr:last-child td {
        border-bottom: none;
    }
    
    .invoice-card tbody tr:hover td {
        background: #f6fbf7;
    }
    
    .payment-card tbody tr:hover td {
        background: #f7fff7;
    }


    /* ========================================= */
    /* 3. أزرار التنقل والطباعة */
    /* ========================================= */
    
    .navigation-buttons {
        margin-top: 50px;
        padding-top: 25px;
        border-top: 2px solid #eee;
        display: flex;
        gap: 20px;
        flex-direction: row-reverse; 
        justify-content: flex-start;
    }

    .back-btn, .dashboard-btn, .print-btn {
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.1em;
        border: none;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        color: white; 
    }

    .back-btn {
        background: #ccc; 
        color: var(--color-text); 
    }

    .back-btn:hover {
        background: #a9a9a9;
        transform: translateY(-2px);
    }

    .dashboard-btn {
        background: var(--color-primary);
    }

    .dashboard-btn:hover {
        background: var(--color-primary-dark);
        transform: translateY(-2px);
    }
    
    /* زر الطباعة */
    .print-btn {
        background: var(--color-accent);
        color: var(--color-text); 
    }
    
    .print-btn:hover {
        background: var(--color-accent-dark);
        transform: translateY(-2px);
    }


    /* تنسيق النص التوضيحي عند عدم وجود بيانات */
    .no-data-message {
        text-align: center; 
        color: #777; 
        padding: 30px; 
        border: 2px dashed #ddd; 
        border-radius: 10px;
        margin-top: 30px;
        font-size: 1.1em;
        background: #fcfcfc;
    }
    
    /* ========================================= */
    /* تنسيقات الطباعة (Media Query) */
    /* ========================================= */
    @media print {
        body {
            background-color: white !important;
            margin: 0;
            padding: 0;
            color: #000;
        }
        .container {
            box-shadow: none !important; 
            border-radius: 0 !important; 
            margin: 0;
            padding: 0;
            max-width: 100%;
        }
        
        /* إخفاء أزرار التنقل والطباعة في نسخة الطباعة */
        .navigation-buttons, .print-btn {
            display: none !important;
        }
        
        /* تنسيقات عامة للطباعة */
        .report-summary, .invoice-card, .payment-card {
            box-shadow: none !important;
            border: 1px solid #ccc;
        }
        
        .invoice-card, .payment-card {
            margin-bottom: 15px;
            padding: 15px;
        }
        
        /* لضمان طباعة الألوان للخلفيات (Chrome/Edge) */
        * {
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        .invoice-card th, .payment-card th {
            background: #eee !important;
            color: #000 !important;
        }
        
        .invoice-card td, .payment-card td, .invoice-details {
            background: white !important;
            color: #000;
        }
        
        .invoice-amount, .payment-amount {
            color: #000 !important;
        }
    }

</style>

<div class="container">
    
    {{-- عنوان التقرير --}}
    <h2>
        تقرير الفترة من {{ $from->format('Y-m-d') }} إلى {{ $to->format('Y-m-d') }} 📋
    </h2>

    {{-- ملخص الأرقام الرئيسية في حاوية بطاقة (Report Summary) --}}
    <div class="report-summary">
        
        {{-- إجمالي الدفعات --}}
        <div class="summary-item payments">
            <h3>إجمالي الدفعات (الواردات)</h3>
            {{-- تطبيق number_format --}}
            <span>{{ number_format($totalPayments) }} ل.س</span>
        </div>
        
        {{-- إجمالي الفواتير --}}
        <div class="summary-item invoices">
            <h3>إجمالي الفواتير (المصروفات)</h3>
             {{-- تطبيق number_format --}}
            <span>{{ number_format($totalInvoices) }} ل.س</span>
        </div>
        
        {{-- الرصيد الكلي --}}
        <div class="summary-item balance">
            <h3>الرصيد الكلي للفترة</h3>
             {{-- تطبيق number_format --}}
            <span>{{ number_format($balance) }} ل.س</span>
        </div>
        
    </div>
    
    {{-- =============================================== --}}
    {{-- عرض تفاصيل الدفعات (الـواردات) --}}
    {{-- =============================================== --}}
    <h3 class="report-section-title payments-color">
        تفاصيل الدفعات والواردات 📥
    </h3>

    @if($payments->isEmpty())
        <p class="no-data-message">
            لا توجد دفعات واردة مسجلة في هذه الفترة الزمنية.
        </p>
    @else
        {{-- نفترض أن $payments هي مجموعة من كائنات الدفعات --}}
        @foreach($payments->sortByDesc('created_at') as $pay)
            <div class="payment-card">
                
                <div class="invoice-header">
                    {{-- العنوان وتاريخ الإنشاء --}}
                    <div>
                        <h3>{{ $pay->title ?? 'دفعة واردة' }}</h3>
                        <small style="display: block; color: #888; margin-top: 5px;">
                            تاريخ التسجيل: {{ $pay->created_at->format('Y-m-d / H:i') }}
                        </small>
                    </div>

                    {{-- رقم الدفعة والإجمالي --}}
                    <div class="invoice-details">
                        <div class="payment-number">رقم الدفعة: {{ $pay->payment_number ?? $pay->id }}</div>
                         {{-- تطبيق number_format --}}
                        <div class="payment-amount">{{ number_format($pay->total_amount) }} ل.س</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width: 70%;">الوصف</th>
                            <th style="width: 30%;">المبلغ (ل.س)</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- تم تعديل المنطق هنا لضمان عرض البند الإجمالي إذا كانت التفاصيل مفقودة --}}
                        @if(isset($pay->items) && is_iterable($pay->items) && count($pay->items) > 0)
                            @foreach($pay->items as $item)
                                <tr>
                                    <td>{{ $item->description ?? 'غير محدد' }}</td>
                                     {{-- تطبيق number_format --}}
                                    <td>{{ number_format($item->amount ?? 0.00) }}</td>
                                </tr>
                            @endforeach
                        @else
                            {{-- إذا لم تكن هناك تفاصيل، نعرض المبلغ الإجمالي كبند واحد --}}
                             <tr>
                                <td>المبلغ الإجمالي للدفعة</td>
                                 {{-- تطبيق number_format --}}
                                <td>{{ number_format($pay->total_amount ?? 0.00) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif
    
    
    {{-- =============================================== --}}
    {{-- عرض تفاصيل الفواتير (المصروفات) --}}
    {{-- =============================================== --}}
    <h3 class="report-section-title invoices-color">
        تفاصيل المصروفات والفواتير 📤
    </h3>
    
    @if($invoices->isEmpty())
        <p class="no-data-message">
            لا توجد فواتير مسجلة في هذه الفترة الزمنية.
        </p>
    @else
        @foreach($invoices->sortByDesc('created_at') as $inv)
            <div class="invoice-card">
                
                <div class="invoice-header">
                    {{-- العنوان وتاريخ الإنشاء --}}
                    <div>
                        <h3>{{ $inv->title ?? 'فاتورة غير معنونة' }}</h3>
                        <small style="display: block; color: #888; margin-top: 5px;">
                            تاريخ الإنشاء: {{ $inv->created_at->format('Y-m-d / H:i') }}
                        </small>
                    </div>

                    {{-- رقم الفاتورة والإجمالي --}}
                    <div class="invoice-details">
                        <div class="invoice-number">رقم الفاتورة: {{ $inv->invoice_number ?? $inv->id }}</div>
                         {{-- تطبيق number_format --}}
                        <div class="invoice-amount">{{ number_format($inv->total_amount) }} ل.س</div>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width: 70%;">العنصر/الوصف</th>
                            <th style="width: 30%;">المبلغ (ل.س)</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- تم تعديل المنطق هنا لضمان عرض البنود أو رسالة "لا توجد تفاصيل" --}}
                        @if(isset($inv->items) && is_iterable($inv->items) && count($inv->items) > 0)
                            @foreach($inv->items as $item)
                                <tr>
                                    <td>{{ $item->description ?? 'غير محدد' }}</td>
                                     {{-- تطبيق number_format --}}
                                    <td>{{ number_format($item->amount ?? 0.00) }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="2" style="text-align: center; color: #999;">لا توجد تفاصيل لعناصر الفاتورة. (المبلغ الإجمالي: {{ number_format($inv->total_amount) }} ل.س)</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        @endforeach
    @endif


    {{-- أزرار التنقل --}}
    <div class="navigation-buttons">
        {{-- زر الطباعة --}}
        <button class="print-btn" onclick="window.print()">🖨️ طباعة التقرير</button>
        
        {{-- أزرار التنقل القديمة --}}
        <a href="{{ route('dashboard') }}" class="dashboard-btn">🏠 الرئيسية</a>
        <button class="back-btn" onclick="history.back()">⬅️ رجوع خطوة</button>
    </div>
</div> 
@endsection