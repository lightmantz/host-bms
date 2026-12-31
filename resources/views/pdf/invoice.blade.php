<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 30px 40px 60px; }
        table { width: 100%; border-collapse: collapse; }

        /* Header */
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px; }
        .header-left { flex: 1; }
        .header-left img { max-height: 70px; max-width: 260px; }
        .header-left .brand-text { font-size: 24px; font-weight: bold; color: #2563eb; }
        .header-left .contact { font-size: 11px; color: #475569; margin-top: 4px; line-height: 1.5; }

        .header-right { text-align: right; }
        .title-line { font-size: 13px; font-weight: bold; letter-spacing: 1px; color: #dc2626; text-transform: uppercase; }
        .title-main { font-size: 26px; font-weight: bold; letter-spacing: 2px; color: #dc2626; text-transform: uppercase; margin-top: 2px; }

        .hr-red { border: 0; border-top: 3px solid #dc2626; margin: 10px 0 16px; }

        /* Meta + Bill To */
        .meta-row { display: flex; justify-content: space-between; margin-bottom: 14px; }
        .meta-left, .meta-right { width: 45%; }
        .meta-line { line-height: 1.7; font-size: 11px; }
        .meta-line strong { color: #475569; font-weight: normal; }
        .meta-value { color: #0f172a; font-weight: 600; }
        .label-upper { font-size: 11px; font-weight: bold; color: #475569; text-transform: uppercase; margin-bottom: 4px; }

        /* Items */
        .items { margin-top: 8px; }
        .items thead th {
            background: #f1f5f9; color: #475569; font-size: 10px;
            text-transform: uppercase; letter-spacing: .5px;
            padding: 8px 8px; text-align: left;
            border-top: 1px solid #cbd5e1; border-bottom: 1px solid #cbd5e1;
        }
        .items tbody td { padding: 8px 8px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        .items .num { text-align: right; }
        .items .center { text-align: center; }

        /* Totals */
        .totals { width: 40%; margin-left: auto; margin-top: 12px; }
        .totals td { padding: 4px 8px; font-size: 11px; }
        .totals .label { text-align: right; color: #475569; }
        .totals .value { text-align: right; font-weight: 600; }
        .totals .grand { border-top: 2px solid #0f172a; font-size: 14px; font-weight: bold; color: #0f172a; padding-top: 6px; }

        /* Payment instructions + Terms */
        .info-blocks { margin-top: 22px; display: flex; gap: 16px; }
        .info-box { flex: 1; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px; background: #f8fafc; }
        .info-box .box-title { font-size: 11px; font-weight: bold; color: #0f172a; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
        .info-box .box-body { font-size: 10.5px; color: #334155; line-height: 1.6; white-space: pre-line; }

        .terms { margin-top: 16px; }
        .terms-title { font-size: 11px; font-weight: bold; color: #0f172a; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
        .terms-body { font-size: 10px; color: #334155; line-height: 1.6; white-space: pre-line; }

        .signature { margin-top: 36px; }
        .signature-line { border-top: 1px solid #0f172a; width: 180px; padding-top: 4px; }
        .signature-name { font-size: 12px; font-weight: bold; color: #0f172a; }
        .signature-title { font-size: 9px; color: #64748b; text-transform: uppercase; letter-spacing: .5px; margin-top: 2px; }

        .footer { position: fixed; bottom: 20px; left: 40px; right: 40px; font-size: 9px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 6px; }
    </style>
</head>
<body>

@php
    $title = match($invoice->invoice_type) {
        'hosting_renewal', 'domain_renewal' => 'RENEWAL',
        'hosting_subscription', 'domain_registration' => 'NEW SERVICE',
        'computer_repair' => 'REPAIR',
        'product_sale' => 'SALES',
        'website_development' => 'PROJECT',
        default => 'TAX',
    };

    $businessName  = \App\Models\Setting::get('business_name', 'LIGHTMAN COMPUTERS TECH');
    $businessPhone = \App\Models\Setting::get('business_phone', '+255 763872771');
    $businessEmail = \App\Models\Setting::get('business_email', 'info@lightmantz.com');
    $businessVat   = (float) \App\Models\Setting::get('business_vat_percentage', 18);
    $terms         = \App\Models\Setting::get('business_terms', '');
    $signName      = \App\Models\Setting::get('business_signatory_name', 'Frank Kifuyo');
    $signTitle     = \App\Models\Setting::get('business_signatory_title', 'SALES MANAGER');

    $bankDetails   = trim((string) \App\Models\Setting::get('bank_details', ''));
    $momoDetails   = trim((string) \App\Models\Setting::get('mobile_money_instructions', ''));

    $subtotal  = (float) $invoice->subtotal;
    $discount  = (float) $invoice->discount;
    $vatAmount = (float) $invoice->tax;
    if ($vatAmount <= 0 && $businessVat > 0) {
        $vatAmount = round(($subtotal - $discount) * ($businessVat / 100), 2);
    }
    $total = $subtotal - $discount + $vatAmount;

    $logoPath = public_path('images/logo.png');
@endphp

{{-- Header --}}
<div class="header">
    <div class="header-left">
        @if(file_exists($logoPath))
            <img src="{{ $logoPath }}" alt="Logo">
        @else
            <div class="brand-text">{{ $businessName }}</div>
        @endif
        <div class="contact">
            {{ $businessPhone }}<br>
            {{ $businessEmail }}
        </div>
    </div>
    <div class="header-right">
        <div class="title-line">{{ $title }}</div>
        <div class="title-main">INVOICE</div>
    </div>
</div>

<hr class="hr-red">

{{-- Meta + Invoice To --}}
<div class="meta-row">
    <div class="meta-left">
        <div class="meta-line"><strong>Invoice No :</strong> <span class="meta-value">{{ $invoice->invoice_number }}</span></div>
        <div class="meta-line"><strong>Invoice Date :</strong> <span class="meta-value">{{ $invoice->invoice_date->format('d/m/Y') }}</span></div>
        <div class="meta-line"><strong>Due Date :</strong> <span class="meta-value">{{ $invoice->due_date->format('d/m/Y') }}</span></div>
    </div>
    <div class="meta-right">
        <div class="label-upper">Invoice to:</div>
        <div class="meta-line">
            <span class="meta-value">{{ $invoice->customer->name }}</span><br>
            @if($invoice->customer->phone_primary) <span>{{ $invoice->customer->phone_primary }}</span><br> @endif
            @if($invoice->customer->email) <span>{{ $invoice->customer->email }}</span> @endif
        </div>
    </div>
</div>

{{-- Items --}}
<table class="items">
    <thead>
        <tr>
            <th style="width: 55%;">Item Description</th>
            <th class="center" style="width: 20%;">Quantity</th>
            <th class="num" style="width: 25%;">Amount (TZS)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->description }}</td>
                <td class="center">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} Pc</td>
                <td class="num">{{ number_format($item->total, 0) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- Totals --}}
<table class="totals">
    <tr><td class="label">Subtotal</td><td class="value">{{ number_format($subtotal, 0) }}</td></tr>
    <tr>
        <td class="label">Discount ({{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }})</td>
        <td class="value">{{ number_format($discount, 0) }}</td>
    </tr>
    <tr>
        <td class="label">VAT ({{ rtrim(rtrim(number_format($businessVat, 2), '0'), '.') }}%)</td>
        <td class="value">{{ number_format($vatAmount, 0) }}</td>
    </tr>
    <tr class="grand">
        <td class="label" style="color:#0f172a; font-weight:bold;">Total</td>
        <td class="value">{{ number_format($total, 0) }}</td>
    </tr>
</table>

{{-- Payment Instructions --}}
@if($bankDetails || $momoDetails)
<div class="info-blocks">
    @if($bankDetails)
    <div class="info-box">
        <div class="box-title">Bank Transfer</div>
        <div class="box-body">{{ $bankDetails }}</div>
    </div>
    @endif

    @if($momoDetails)
    <div class="info-box">
        <div class="box-title">Mobile Money</div>
        <div class="box-body">{{ $momoDetails }}</div>
    </div>
    @endif
</div>
@endif

{{-- Terms --}}
@if($terms)
<div class="terms">
    <div class="terms-title">Terms &amp; Conditions</div>
    <div class="terms-body">{{ $terms }}</div>
</div>
@endif

{{-- Signature --}}
<div class="signature">
    <div class="signature-line">
        <div class="signature-name">{{ $signName }}</div>
        <div class="signature-title">{{ $signTitle }}</div>
    </div>
</div>

<div class="footer">
    {{ $businessName }}
    @if(\App\Models\Setting::get('business_tin')) · TIN: {{ \App\Models\Setting::get('business_tin') }} @endif
    · Generated {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>