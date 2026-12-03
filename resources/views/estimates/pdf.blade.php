{{-- resources/views/estimates/pdf.blade.php --}}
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

  /* ── Bill To + Meta ── */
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

  /* ── Status pill (kept in the same muted palette as the rest of the doc) ── */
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
  .status-pending, .status-email_failed { background: #f0f0f0; color: #555; }
  .status-emailed                       { background: #e3f0ee; color: #04657d; }
  .status-completed, .status-converted  { background: #e2f1ee; color: #2a7a6e; }
  .status-cancelled                     { background: #f3e6e6; color: #8a3b3b; }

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

  /* ── Validity notice (quote-specific, styled like the amount-due box) ── */
  .validity-box {
    clear: both;
    margin-top: 18px;
    background: #f0f0f0;
    border-radius: 4px;
    padding: 8px 14px;
    font-size: 11px;
    color: #555;
  }
  .validity-box strong { color: #1a1a1a; }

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
        <div class="invoice-heading">QUOTATION</div>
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

  <!-- Quote For + Estimate Meta -->
  <table class="meta-table">
    <tr>
      <td style="width: 50%;">
        <div class="bill-label">Quote For</div>
        <div class="bill-name">{{ $estimate->name }}</div>
        <div class="bill-detail">
          @if($estimate->email) {{ $estimate->email }} @endif
          @if($estimate->phone) {{ $estimate->phone }} @endif
          @if($estimate->address) {!! nl2br(e($estimate->address)) !!} @endif
          @if($estimate->city)    {{ $estimate->city }}<br> @endif
          @if($estimate->state)   {{ $estimate->state }}<br> @endif
          @if($estimate->postal_code) {{ $estimate->postal_code }} @endif
        </div>
      </td>
      <td style="text-align: right; vertical-align: top;">
        <div class="meta-right">
          <div class="meta-row"><span class="meta-label">Quote Number: </span>{{ $estimate->quote_number }}</div>
          <div class="meta-row"><span class="meta-label">Quote Date: </span>{{ $estimate->created_at->format('F j, Y') }}</div>
          @if($estimate->expiry_date)
          <div class="meta-row"><span class="meta-label">Valid Until: </span>{{ $estimate->expiry_date->format('F j, Y') }}</div>
          @endif
        </div>
        <div style="text-align: right; margin-top: 8px;">
          <div class="amount-due-box">
            <div class="amount-due-inner">
              <div class="amount-due-label">Quotation Total (ZAR):</div>
              <div class="amount-due-value">R {{ number_format($estimate->total_amount, 2) }}</div>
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
        <th style="width: 46%;">Products</th>
        <th class="text-right" style="width: 14%;">Quantity</th>
        <th class="text-right" style="width: 20%;">Price</th>
        <th class="text-right" style="width: 20%;">Amount</th>
      </tr>
    </thead>
    <tbody>
      @foreach($estimate->services as $estimateService)
      <tr>
        <td>
          <div class="item-title">{{ $estimateService->service->name ?? 'Service' }}</div>
          @if($estimateService->service?->description)
            <div class="item-sub">{{ $estimateService->service->description }}</div>
          @endif
        </td>
        <td class="text-right">1</td>
        <td class="text-right">R{{ number_format($estimateService->price, 2) }}</td>
        <td class="text-right">R{{ number_format($estimateService->price, 2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <!-- Totals -->
  <div class="clearfix">
    <div class="totals-inner">
      <table class="t-row grand-total"><tr>
        <td class="t-label">Total (ZAR):</td>
        <td class="t-value">R{{ number_format($estimate->total_amount, 2) }}</td>
      </tr></table>
    </div>
  </div>

  @if($estimate->expiry_date)
  <div class="validity-box">
    This quotation is valid until <strong>{{ $estimate->expiry_date->format('F j, Y') }}</strong>. Prices and availability are not guaranteed after this date.
  </div>
  @endif

  <!-- Notes / Terms -->
  @if($estimate->notes || $estimate->terms)
  <div class="notes-section">
    <div class="notes-label">Notes / Terms</div>
    <div class="notes-text">
      @if($estimate->notes) {!! nl2br(e($estimate->notes)) !!} @endif
      @if($estimate->notes && $estimate->terms) <br> @endif
      @if($estimate->terms) {!! nl2br(e($estimate->terms)) !!} @endif
    </div>
  </div>
  @endif

  <!-- Footer -->
  <div class="footer">
    Thank you for considering {{ config('invoice.company_name', config('app.name')) }}
  </div>

</div>
</body>
</html>