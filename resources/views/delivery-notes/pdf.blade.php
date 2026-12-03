{{-- resources/views/delivery-notes/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Helvetica', 'DejaVu Sans', Arial, sans-serif;
    font-weight: 400;
    font-size: 12px;
    color: #1a1a1a;
    background: #fff;
  }

  .page { padding: 40px 48px; }

  /* ── Header ── */
  .header-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
  .header-table td { vertical-align: top; padding: 0; border: none; }

  .logo-img         { max-height: 60px; max-width: 160px; }
  .logo-placeholder { font-size: 20px; font-weight: 700; color: #1a1a1a; }

  .invoice-heading {
    font-size: 34px;
    font-weight: 700;
    color: #1a1a1a;
    letter-spacing: 1px;
    line-height: 1;
    margin-bottom: 6px;
  }
  .company-name-text {
    font-weight: 700;
    font-size: 12px;
    line-height: 1.4;
  }
  .company-detail {
    font-size: 11px;
    color: #333;
    line-height: 1.5;
  }

  /* ── Divider ── */
  .divider { border: none; border-top: 1px solid #ccc; margin-bottom: 20px; }

  /* ── Deliver To + Meta ── */
  .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
  .meta-table td { vertical-align: top; padding: 0; border: none; }

  .bill-label {
    font-size: 10px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 3px;
    font-weight: 500;
  }
  .bill-name   { font-weight: 700; font-size: 13px; line-height: 1.3; }
  .bill-detail {
    font-size: 11px;
    color: #333;
    line-height: 1.5;
    margin-top: 2px;
  }

  .meta-right  { text-align: right; }
  .meta-row    { font-size: 12px; line-height: 1.6; }
  .meta-label  { color: #555; }

  .amount-due-box {
    display: inline-table;
    background: #f0f0f0;
    border-radius: 4px;
    margin-top: 6px;
  }
  .amount-due-inner  { display: table-cell; padding: 5px 14px; }
  .amount-due-label  { font-size: 11px; font-weight: 700; line-height: 1.3; }
  .amount-due-value  { font-size: 14px; font-weight: 700; line-height: 1.3; }

  /* ── Status pill (same muted palette as the rest of the doc) ── */
  .status-pill {
    display: inline-table;
    padding: 3px 10px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    margin-top: 6px;
  }
  .status-draft, .status-pending { background: #f0f0f0; color: #555; }
  .status-delivered              { background: #e2f1ee; color: #2a7a6e; }
  .status-cancelled              { background: #f3e6e6; color: #8a3b3b; }

  /* ── Items table ── */
  .items-table { width: 100%; border-collapse: collapse; }

  .items-table thead tr { background: #207d67; }
  .items-table thead th {
    padding: 9px 14px;
    font-size: 11px;
    font-weight: 700;
    color: #fff;
    text-align: left;
    letter-spacing: 0.2px;
  }
  .items-table thead th.text-right { text-align: right; }

  .items-table tbody td {
    padding: 10px 14px;
    font-size: 12px;
    color: #1a1a1a;
    border-bottom: 1px solid #eee;
    vertical-align: top;
  }
  .items-table tbody td.text-right { text-align: right; }
  .item-title { font-weight: 700; font-size: 12px; line-height: 1.3; }
  .item-sub   { font-size: 11px; color: #555; margin-top: 1px; line-height: 1.3; }

  /* ── Totals ── */
  .totals-outer { width: 100%; border-collapse: collapse; margin-top: 2px; }
  .totals-outer td { border: none; padding: 0; }
  .totals-inner { width: 260px; float: right; }

  .t-row {
    width: 100%;
    border-collapse: collapse;
    border-bottom: 1px solid #eee;
  }
  .t-row td { padding: 6px 0; font-size: 12px; }
  .t-label { color: #555; text-align: right; padding-right: 18px; }
  .t-value { text-align: right; white-space: nowrap; }

  .t-row.grand-total { border-top: 1px solid #bbb; border-bottom: 1px solid #bbb; }
  .t-row.grand-total td { font-weight: 700; font-size: 13px; padding: 8px 0; }

  /* ── Proof of delivery (styled like the invoice's notes section) ── */
  .proof-section { margin-top: 28px; clear: both; }
  .proof-label {
    font-weight: 700;
    font-size: 12px;
    margin-bottom: 8px;
  }
  .proof-table { width: 100%; border-collapse: collapse; }
  .proof-table td {
    font-size: 11px;
    color: #333;
    padding: 4px 0;
    vertical-align: top;
  }
  .proof-table td:first-child {
    color: #888;
    text-transform: uppercase;
    font-size: 10px;
    letter-spacing: 0.5px;
    width: 140px;
  }

  /* ── Notes ── */
  .notes-section { margin-top: 28px; clear: both; }
  .notes-label {
    font-weight: 700;
    font-size: 12px;
    margin-bottom: 4px;
  }
  .notes-text {
    font-size: 11px;
    color: #333;
    line-height: 1.5;
  }

  /* ── Footer ── */
  .footer {
    margin-top: 52px;
    text-align: center;
    font-size: 11px;
    color: #aaa;
  }

  .clearfix::after { content: ''; display: table; clear: both; }

</style>
</head>
<body>
<div class="page">

  @php
    $totalQuantity = $deliveryNote->items->sum('quantity');
  @endphp

  <!-- Header -->
  <table class="header-table">
    <tr>
      <td style="width: 45%;">
        @php
            $logoFile = public_path('assets/images/logo/apex-logo-vert.png');
            $logoSrc  = null;
            if (file_exists($logoFile)) {
                $type    = pathinfo($logoFile, PATHINFO_EXTENSION);
                $data    = base64_encode(file_get_contents($logoFile));
                $logoSrc = 'data:image/' . $type . ';base64,' . $data;
            }
        @endphp

        @if($logoSrc)
            <img src="{{ $logoSrc }}" class="logo-img" alt="Logo">
        @else
            <div class="logo-placeholder">{{ config('invoice.company_name', config('app.name')) }}</div>
        @endif
      </td>
      <td style="text-align: right;">
        <div class="invoice-heading">DELIVERY NOTE</div>
        <div class="company-name-text">{{ config('invoice.company_name', config('app.name')) }}</div>
        <div class="company-detail">
          @if(config('invoice.address_line1')) {{ config('invoice.address_line1') }}<br> @endif
          @if(config('invoice.address_line2')) {{ config('invoice.address_line2') }}<br> @endif
          @if(config('invoice.city'))          {{ config('invoice.city') }}<br> @endif
          @if(config('invoice.country'))       {{ config('invoice.country') }}<br> @endif
          @if(config('invoice.phone'))         <br>Mobile: {{ config('invoice.phone') }}<br> @endif
          @if(config('invoice.website'))       {{ config('invoice.website') }} @endif
        </div>
      </td>
    </tr>
  </table>

  <hr class="divider">

  <!-- Deliver To + Delivery Meta -->
  <table class="meta-table">
    <tr>
      <td style="width: 50%;">
        <div class="bill-label">Deliver To</div>
        <div class="bill-name">{{ $deliveryNote->client->name }}</div>
        <div class="bill-detail">
          @if($deliveryNote->client->phone) {{ $deliveryNote->client->phone }}<br> @endif
          @if($deliveryNote->client->email) {{ $deliveryNote->client->email }}<br> @endif
          @if($deliveryNote->delivery_address)
            {!! nl2br(e($deliveryNote->delivery_address)) !!}
          @elseif($deliveryNote->client->address)
            {!! nl2br(e($deliveryNote->client->address)) !!}<br>
            {{ collect([$deliveryNote->client->city, $deliveryNote->client->state, $deliveryNote->client->postal_code])->filter()->implode(', ') }}
          @endif
        </div>
      </td>
      <td style="text-align: right; vertical-align: top;">
        <div class="meta-right">
          <div class="meta-row"><span class="meta-label">Delivery Number: </span>{{ $deliveryNote->delivery_number }}</div>
          <div class="meta-row"><span class="meta-label">Delivery Date: </span>{{ $deliveryNote->delivery_date->format('F j, Y') }}</div>
          @if($deliveryNote->invoice)
          <div class="meta-row"><span class="meta-label">Invoice Ref: </span>{{ $deliveryNote->invoice->invoice_number }}</div>
          @endif
          @if($deliveryNote->estimate)
          <div class="meta-row"><span class="meta-label">Quote Ref: </span>{{ $deliveryNote->estimate->quote_number }}</div>
          @endif
        </div>
        <div style="text-align: right; margin-top: 8px;">
          <div class="amount-due-box">
            <div class="amount-due-inner">
              <div class="amount-due-label">Total Quantity:</div>
              <div class="amount-due-value">{{ number_format($totalQuantity, 0) }}</div>
            </div>
          </div>
        </div>
      </td>
    </tr>
  </table>

  <!-- Line Items -->
  <table class="items-table">
    <thead>
      <tr>
        <th style="width: 60%;">Description</th>
        <th style="width: 20%;">Unit</th>
        <th class="text-right" style="width: 20%;">Quantity</th>
      </tr>
    </thead>
    <tbody>
      @foreach($deliveryNote->items as $item)
      <tr>
        <td>
          <div class="item-title">{{ $item->service?->name ?? $item->description }}</div>
          @if($item->service && $item->description !== $item->service->name)
            <div class="item-sub">{{ $item->description }}</div>
          @endif
        </td>
        <td>{{ $item->unit ?? '—' }}</td>
        <td class="text-right">{{ number_format($item->quantity, 2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <!-- Totals -->
  <div class="clearfix">
    <div class="totals-inner">
      <table class="t-row grand-total"><tr>
        <td class="t-label">Total Quantity:</td>
        <td class="t-value">{{ number_format($totalQuantity, 0) }}</td>
      </tr></table>
    </div>
  </div>

  <!-- Proof of Delivery -->
  @if($deliveryNote->status === 'delivered')
  <div class="proof-section">
    <div class="proof-label">Proof of Delivery</div>
    <table class="proof-table">
      <tr>
        <td>Received By</td>
        <td>{{ $deliveryNote->received_by ?? '—' }}</td>
      </tr>
      <tr>
        <td>Received Date</td>
        <td>{{ $deliveryNote->received_date?->format('F j, Y') ?? '—' }}</td>
      </tr>
    </table>
  </div>
  @endif

  <!-- Notes -->
  @if($deliveryNote->notes)
  <div class="notes-section">
    <div class="notes-label">Notes</div>
    <div class="notes-text">
      {!! nl2br(e($deliveryNote->notes)) !!}
    </div>
  </div>
  @endif

  <!-- Footer -->
  <div class="footer">
    Thank you for choosing {{ config('invoice.company_name', config('app.name')) }} — please retain this delivery note for your records.
  </div>

</div>
</body>
</html>