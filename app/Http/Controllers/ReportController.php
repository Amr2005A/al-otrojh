<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Invoice;
use Carbon\Carbon;

class ReportController extends Controller
{
    // صفحة اختيار الفترة
    public function index()
    {
        return view('reports.index'); // الصفحة فيها الفورم لاختيار التاريخ
    }

    // عرض التقرير
   public function show(Request $request)
{
    $request->validate([
        'from' => 'required|date',
        'to' => 'required|date|after_or_equal:from',
    ]);

    $from = Carbon::parse($request->from)->startOfDay();
    $to   = Carbon::parse($request->to)->endOfDay();

    $payments = Payment::whereBetween('created_at', [$from, $to])->get();
    $invoices = Invoice::with('items')
    ->whereBetween('created_at', [$from, $to])
    ->orderBy('created_at')
    ->get();

    $totalPayments = $payments->sum('amount');
    $totalInvoices = $invoices->sum('total_amount');
    $balance = $totalPayments - $totalInvoices;

    return view('reports.show', compact(
        'payments', 'invoices', 'from', 'to', 'totalPayments', 'totalInvoices', 'balance'
    ));
}

}
