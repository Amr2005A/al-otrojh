<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sequence;



class PaymentController extends Controller
{
    // عرض صفحة سجل الدفعات
   public function index()
{
    $payments = Payment::orderBy('payment_number')->get(); // ترتيب حسب الرقم المتسلسل
    $balance = $payments->sum('amount'); // حساب الرصيد الحالي

    return view('payments.index', compact('payments', 'balance'));
}


    // حفظ دفعة جديدة
 public function store(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric',
        'description' => 'nullable|string',
    ]);

    // 🔥 الحصول على الرقم المتسلسل التالي من جدول Sequence
    $sequence = Sequence::first(); // لازم يكون موجود صف واحد فقط فيه عمود last_number
    if(!$sequence) {
        // لو ما فيه جدول sequence جاهز، أنشئ واحد
        $sequence = DB::table('sequences')->insertGetId(['last_number' => 0]);
        $sequence = Sequence::first();
    }

    $nextNumber = $sequence->last_number + 1;

    Payment::create([
        'amount' => $request->amount,
        'description' => $request->description,
        'payment_number' => $nextNumber,
    ]);

    $sequence->update(['last_number' => $nextNumber]);

    return redirect()->route('payments.index')->with('success', 'تمت إضافة الدفعة بنجاح');
}


     public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $payment->update($request->only('amount', 'description'));

        return redirect()->route('payments.index')->with('success', 'تم تعديل الدفعة بنجاح');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'تم حذف الدفعة بنجاح');
    }
}
