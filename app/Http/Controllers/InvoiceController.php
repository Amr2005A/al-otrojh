<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sequence;


class InvoiceController extends Controller
{
    // عرض صفحة الفواتير
    public function index()
    {
        $invoices = Invoice::with('items')->orderBy('invoice_number')->get();
        return view('invoices.index', compact('invoices'));
    }

    // صفحة تعديل فاتورة
    public function edit($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        return view('invoices.edit', compact('invoice'));
    }

    // حفظ التعديلات
    public function updateInvoice(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'items.*.description' => 'required|string',
            'items.*.amount' => 'required|numeric',
        ]);

        $invoice = Invoice::with('items')->findOrFail($id);
        $invoice->title = $request->title;
        $invoice->total_amount = array_sum(array_column($request->items, 'amount'));
        $invoice->save();

        // تحديث البنود: نمسح القديم ونضيف الجديد
        $invoice->items()->delete();
        foreach ($request->items as $item) {
            $invoice->items()->create($item);
        }

        return redirect()->route('invoices.index')->with('success', 'تم تعديل الفاتورة بنجاح');
    }

    // حذف فاتورة
    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->items()->delete();
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'تم حذف الفاتورة بنجاح');
    }

    // عرض نموذج إنشاء فاتورة جديدة
    public function create()
    {
        return view('invoices.create');
    }

    // حفظ فاتورة جديدة مع تفاصيلها
  public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string',
        'items.*.description' => 'required|string',
        'items.*.amount' => 'required|numeric',
    ]);

    $total_amount = array_sum(array_column($request->items, 'amount'));

    // 🔥 الحصول على الرقم الموحد التالي
   $sequence = Sequence::first();
if (!$sequence) {
    $sequence = Sequence::create(['last_number' => 0]);
}

$nextNumber = $sequence->last_number + 1;

$invoice = Invoice::create([
    'title' => $request->title,
    'total_amount' => $total_amount,
    'invoice_number' => $nextNumber,
]);

// تحديث الرقم في جدول sequences
$sequence->update(['last_number' => $nextNumber]);
    foreach ($request->items as $item) {
        $invoice->items()->create($item);
    }

    return redirect()->route('invoices.index')->with('success', 'تمت إضافة الفاتورة بنجاح');
}

public function update(Request $request, Invoice $invoice)
{
    $request->validate([
        'title' => 'required|string',
        'items.*.description' => 'required|string',
        'items.*.amount' => 'required|numeric',
    ]);

    // حساب المبلغ الإجمالي الجديد
    $total_amount = array_sum(array_column($request->items, 'amount'));

    // تحديث بيانات الفاتورة
    $invoice->update([
        'title' => $request->title,
        'total_amount' => $total_amount,
        // لا نغير invoice_number
    ]);

    // حذف البنود القديمة
    $invoice->items()->delete();

    // إضافة البنود الجديدة
    foreach ($request->items as $item) {
        $invoice->items()->create($item);
    }

    return redirect()->route('invoices.index')->with('success', 'تم تحديث الفاتورة بنجاح');
}
}
