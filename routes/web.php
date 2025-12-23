<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Models\Payment;
use App\Models\Invoice;
use Carbon\Carbon;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InvoiceController;


// صفحة تسجيل الدخول
Route::get('/', function(){
    return view('login');
})->name('login');

// التحقق من كلمة السر
Route::post('/login', function(Request $request){
    $setting = Setting::first();

    if (!$setting) {
        $setting = Setting::create(['password' => '285009']);
    }

    if($request->password === $setting->password){
        session(['logged_in' => true]);
        return redirect()->route('dashboard');
    } 
    return redirect()->back()->with('error', 'كلمة السر خاطئة');
})->name('login.check');

// حماية جميع الصفحات بما فيها الداشبورد
Route::middleware(['check.password'])->group(function(){

    // الداشبورد
    Route::get('/dashboard', function () {

        // الرصيد الحالي
        $total_payments = Payment::sum('amount');
        $total_invoices = Invoice::sum('total_amount');
        $balance = $total_payments - $total_invoices;

        // الشهر الحالي
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // إحصائيات الشهر
        $monthly_payments = Payment::whereYear('created_at', $currentYear)
                                   ->whereMonth('created_at', $currentMonth)
                                   ->sum('amount');

        $monthly_invoices = Invoice::whereYear('created_at', $currentYear)
                                   ->whereMonth('created_at', $currentMonth)
                                   ->sum('total_amount');

        $monthly_balance = $monthly_payments - $monthly_invoices;

        return view('dashboard', compact(
            'balance', 'monthly_payments', 'monthly_invoices', 'monthly_balance'
        ));

    })->name('dashboard');

    // الدفعات
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

    // الفواتير
    Route::get('/invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [\App\Http\Controllers\InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices', [\App\Http\Controllers\InvoiceController::class, 'store'])->name('invoices.store');

    // الإعدادات
    Route::get('/settings', function(){
        return view('settings');
    })->name('settings');

    Route::post('/settings', function(Request $request){
        $setting = Setting::first();
        $setting->update(['password' => $request->new_password]);
        return redirect()->back()->with('success', 'تم تحديث كلمة السر بنجاح');
    })->name('settings.update');

});
// صفحة اختيار التاريخ
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// عرض التقرير ضمن الصفحة
Route::post('/reports/show', [ReportController::class, 'show'])->name('reports.show');

// توليد PDF
Route::post('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');

Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])
    ->name('settings.index');

Route::post('/settings/update', [\App\Http\Controllers\SettingsController::class, 'update'])
    ->name('settings.update');
// الفواتير
Route::resource('invoices', InvoiceController::class)->except(['show', 'edit', 'create']);

// الدفعات
Route::resource('payments', PaymentController::class)->except(['show', 'edit', 'create']);
// فواتير
Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/{id}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
Route::put('/invoices/{id}', [InvoiceController::class, 'updateInvoice'])->name('invoices.update');
Route::delete('/invoices/{id}', [InvoiceController::class, 'deleteInvoice'])->name('invoices.delete');
// Payments
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.delete');
