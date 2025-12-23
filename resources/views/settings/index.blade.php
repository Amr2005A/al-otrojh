@extends('layouts.app')

@section('content')

<style>
    /* ========================================= */
    /* الهوية البصرية لمشروع الأترجة */
    /* ========================================= */
    :root {
        --color-primary: #4a785d; /* أخضر زيتوني ناعم */
        --color-accent: #ffc107;  /* لون الأترجة - ذهبي/أصفر */
        --color-background: #fcfcf0; /* بيج فاتح/أبيض نقي */
        --color-text: #333333;
        --color-success: #2c523d; /* لون أخضر للنجاح */
        --color-success-bg: #d1fae5; 
    }

    /* تنسيق الحاوية الرئيسية */
    .settings-container {
        max-width: 650px; 
        margin: 50px auto; 
        background: white;
        padding: 35px;
        border-radius: 18px; 
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border-top: 5px solid var(--color-accent); 
        position: relative; /* مهم للطبقة الشفافة */
    }

    h2 {
        color: var(--color-primary);
        border-bottom: 2px solid var(--color-accent);
        padding-bottom: 5px;
        margin-bottom: 30px;
        display: inline-block;
        font-size: 1.8em;
    }

    /* تنسيق رسالة النجاح */
    .success-message {
        padding: 15px; 
        background: var(--color-success-bg); 
        margin-bottom: 25px; 
        border-radius: 8px;
        color: var(--color-success);
        border: 1px solid #a7e0c3;
        font-weight: bold;
    }

    /* تنسيق التسميات وحقول الإدخال */
    label {
        display: block;
        font-weight: bold;
        color: var(--color-primary);
        margin-bottom: 5px;
        margin-top: 15px;
        font-size: 1.1em;
    }

    .settings-input {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 10px;
        border: 1px solid #ddd;
        box-sizing: border-box;
        font-size: 1em;
        background-color: #f7f7f7; /* لجعلها تبدو غير قابلة للكتابة */
        color: #888;
    }

    /* زر الحفظ (يظهر تحت الطبقة الشفافة) */
    .save-btn {
        padding: 14px 30px;
        background: var(--color-primary);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1.2em;
        font-weight: bold;
        margin-top: 25px;
        opacity: 0.7; /* لتبدو غير نشطة */
        cursor: not-allowed;
    }

    /* ========================================= */
    /* الطبقة الشفافة والرسالة (SOON) */
    /* ========================================= */
    .soon-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.85); /* خلفية بيضاء شفافة */
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        pointer-events: none; /* مهم لتمكين النقر على زر الرجوع إذا كان خارج الفورم */
        cursor: not-allowed;
    }
    
    .soon-overlay h1 {
        font-size: 4em;
        color: var(--color-accent); 
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        transform: rotate(-10deg); /* إمالة بسيطة لزيادة الجاذبية */
        opacity: 1; 
        font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif; /* خط قوي */
        border: 5px dashed var(--color-accent);
        padding: 15px 30px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.7);
    }
    
    /* تنسيق أزرار التنقل للرجوع */
    .navigation-buttons {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .dashboard-btn {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        background: var(--color-accent); 
        color: var(--color-text);
        transition: background 0.3s;
    }

    .dashboard-btn:hover {
        background: #e6a800;
    }
</style>

<div class="settings-container" style="direction: rtl; text-align:right;">

    <div class="soon-overlay">
        <h1>قريباً ✨ Soon</h1>
    </div>

    <h2 style="color:#4a785d; margin-bottom:20px;">⚙️ الإعدادات العامة</h2>

    @if(session('success'))
        <p class="success-message">✅ {{ session('success') }}</p>
    @endif

    <form action="{{ route('settings.update') }}" method="POST">
        @csrf

        <label for="app_name">اسم التطبيق:</label>
        <input type="text" id="app_name" name="app_name" value="{{ $settings['app_name'] }}" class="settings-input" readonly>

        <label for="system_password">كلمة السر للدخول:</label>
        <input type="text" id="system_password" name="system_password" value="{{ $settings['system_password'] }}" class="settings-input" readonly>

        <label for="invoice_start_number">رقم الفاتورة الابتدائي:</label>
        <input type="number" id="invoice_start_number" name="invoice_start_number" value="{{ $settings['invoice_start_number'] }}" class="settings-input" readonly>

        <button type="submit" class="save-btn" disabled>💾 حفظ الإعدادات</button>
    </form>
    
    <div class="navigation-buttons">
        <a href="{{ route('dashboard') }}" class="dashboard-btn">🏠 الرجوع للوحة التحكم</a>
    </div>

</div>
@endsection