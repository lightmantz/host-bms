@extends('pdf.layout')

@section('title', 'Receipt ' . $payment->receipt->receipt_number)

@section('content')
@php
    $businessName = \App\Models\Setting::get('business_name', config('app.name'));
    $businessAddr = \App\Models\Setting::get('business_address');
    $businessPhone = \App\Models\Setting::get('business_phone');
    $businessEmail = \App\Models\Setting::get('business_email');
    $methodLabel = ucwords(str_replace('_', ' ', $payment->method));
@endphp

<div class="header">
    <div>
        <div class="brand">{{ $businessName }}</div>
        <div class="muted" style="font-size:11px;">
            @if($businessAddr) {{ $businessAddr }}<br> @endif
            @if($businessPhone) {{ $businessPhone }} @endif
            @if($businessEmail) · {{ $businessEmail }} @endif
        </div>
    </div>
    <div style="text-align:right;">
        <div class="h-title">RECEIPT</div>
        <div style="font-family:monospace;font-size:13px;">{{ $payment->receipt->receipt_number }}</div>
        <div class="muted" style="margin-top:4px;">
            <span class="badge badge-paid">paid</span>
        </div>
    </div>
</div>

<div style="display:flex;gap:20px;margin-bottom:20px;">
    <div style="flex:1;">
        <div class="muted" style="font-size:10px;text-transform:uppercase;">Received From</div>
        <div class="info-block">
            <strong>{{ $payment->customer->name }}</strong><br>
            @if($payment->customer->address) {{ $payment->customer->address }}<br> @endif
            @if($payment->customer->email) {{ $payment->customer->email }}<br> @endif
            @if($payment->customer->phone_primary) {{ $payment->customer->phone_primary }} @endif
        </div>
    </div>
    <div style="width:240px;">
        <div class="info-block"><strong>Receipt Date</strong> {{ $payment->receipt->receipt_date->format('d/m/Y') }}</div>
        <div class="info-block"><strong>Payment Ref</strong> {{ $payment->payment_reference }}</div>
        <div class="info-block"><strong>Method</strong> {{ $methodLabel }}</div>
        @if($payment->transaction_reference)
            <div class="info-block"><strong>Txn Ref</strong> {{ $payment->transaction_reference }}</div>
        @endif
    </div>
</div>

<table class="items">
    <thead>
        <tr>
            <th style="width:40%;">Invoice</th>
            <th style="width:25%;">Invoice Date</th>
            <th class="num" style="width:35%;">Amount Applied</th>
        </tr>
    </thead>
    <tbody>
        @forelse($payment->allocations as $a)
            <tr>
                <td>{{ $a->invoice->invoice_number }}</td>
                <td>{{ $a->invoice->invoice_date->format('d/m/Y') }}</td>
                <td class="num">TZS {{ number_format($a->allocated_amount, 0) }}</td>
            </tr>
        @empty
            <tr><td colspan="3" style="text-align:center;color:#94a3b8;">Unallocated payment</td></tr>
        @endforelse
    </tbody>
</table>

<table style="margin-top:16px;">
    <tr>
        <td style="width:55%;vertical-align:top;">
            @if($payment->notes)
                <div class="muted" style="font-size:10px;text-transform:uppercase;">Notes</div>
                <div style="font-size:11px;">{{ $payment->notes }}</div>
            @endif
        </td>
        <td style="width:45%;">
            <table class="totals">
                <tr class="grand">
                    <td class="label">Total Received</td>
                    <td class="value">TZS {{ number_format($payment->amount, 0) }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<div style="margin-top:30px;text-align:center;color:#64748b;font-size:11px;">
    Thank you for your business.
</div>
@endsection