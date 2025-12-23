<style>
    /* تنسيقات أساسية للطباعة والـ PDF */
    body {
        font-family: 'Arial', 'Tahoma', sans-serif;
        direction: rtl;
        text-align: right;
        color: #333;
    }
    h2 {
        text-align: center;
        color: #4a785d; /* الأخضر الزيتوني */
        border-bottom: 3px solid #ffc107; /* الأترجة */
        padding-bottom: 5px;
        margin-bottom: 30px;
    }
    h3 {
        color: #4a785d;
        border-right: 3px solid #ffc107;
        padding-right: 10px;
        margin-top: 25px;
    }
    p {
        line-height: 1.8;
    }
    strong {
        color: #3c624d;
    }

    /* تنسيق الجدول */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: right;
    }
    th {
        background-color: #4a785d;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    
    /* تنسيق الفواتير */
    .invoice-section {
        border: 1px solid #4a785d;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
        background-color: #fcfcf0;
    }
    .invoice-section ul {
        list-style-type: none;
        padding: 0;
        margin-top: 5px;
    }
    .invoice-section li {
        margin-bottom: 3px;
        padding-right: 15px;
        position: relative;
    }
    .invoice-section li::before {
        content: '•';
        color: #ffc107;
        position: absolute;
        right: 0;
    }
    hr {
        border: 0;
        border-top: 1px dashed #ccc;
        margin: 20px 0;
    }
</style>

<h2 style="text-align:center;">التقرير المالي 🌿</h2>
<p style="text-align:center;">
    **من:** {{ $from }} <span style="margin-right: 15px;"></span> **إلى:** {{ $to }}
</p>

<div style="border: 2px solid #ffc107; padding: 15px; margin: 20px 0; background-color: #fffbe5;">
    <h3>ملخص الإحصائيات</h3>
    <p>إجمالي الدفعات: <strong style="font-size: 1.1em;">{{ $sumPayments }} ل.س</strong></p>
    <p>إجمالي الفواتير: <strong style="font-size: 1.1em;">{{ $sumInvoices }} ل.س</strong></p>
    <p style="font-size: 1.2em;">صافي الحركة: <strong style="color: #4a785d;">{{ $sumPayments - $sumInvoices }} ل.س</strong></p>
</div>


<h3>سجل الدفعات (الواردات)</h3>
<table width="100%" border="1" cellspacing="0">
    <tr>
        <th>المبلغ</th>
        <th>التفاصيل</th>
        <th>التاريخ</th>
    </tr>
    @foreach($payments as $p)
    <tr>
        <td>{{ $p->amount }}</td>
        <td>{{ $p->details }}</td>
        <td>{{ $p->created_at }}</td>
    </tr>
    @endforeach
</table>

<h3>الفواتير (المصروفات)</h3>

@foreach($invoices as $invoice)
<div class="invoice-section">
    <p>
        <strong>رقم الفاتورة:</strong> {{ $invoice->id }}<br>
        <strong>العنوان:</strong> {{ $invoice->title }}<br>
        <strong>المبلغ الكلي:</strong> {{ $invoice->total_amount }} ل.س<br>
        <strong>التاريخ:</strong> {{ $invoice->created_at }}
    </p>

    <p style="font-weight: bold; color: #ffc107;">بنود الفاتورة:</p>
    <ul>
        @foreach($invoice->details as $d)
            <li>{{ $d->item }} — **{{ $d->price }}** ل.س</li>
        @endforeach
    </ul>
</div>
<hr>
@endforeach