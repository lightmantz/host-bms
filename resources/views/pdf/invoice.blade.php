@extends('pdf.layout')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
@php
    $businessName = \App\Models\Setting::get('business_name', config('app.name'));
    $businessAddr = \App\Models\Setting::get('business_address');
    $businessPhone = \App\Models\Setting::get('business_phone');
    $businessEmail = \App\Models\Setting::get('business_email');
    $businessTin = \App\Models\Setting::get('business_tin');
    $bankDetails = \App\Models\Setting::get('bank_details');
    $mobileMoney = \App\Models\Setting::get('mobile_money_instructions');
@endphp

<div class="header">
    <div>
        <div class="brand">{{ $businessName }}</div>
        <div class="muted" style="font-size:11px;">
            @if($businessAddr) {{ $businessAddr }}<br> @endif
            @if($businessPhone) {{ $businessPhone }} @endif
            @if($businessEmail) · {{ $businessEmail }} @endif
            @if($businessTin) <br>TIN: {{ $businessTin }} @endif
        </div>
    </div>
    <div style="text-align:right;">
        <div class="h-title">INVOICE</div>
        <div style="font-family:monospace;font-size:13px;">{{ $invoice->invoice_number }}</div>
        <div class="muted" style="margin-top:4px;">
            <span class="badge badge-{{ $invoice->status === 'partially_paid' ? 'partial' : $invoice->status }}">
                {{ str_replace('_', ' ', $invoice->status) }}
            </span>
        </div>
    </div>
</div>

<div style="display:flex;gap:20px;margin-bottom:20px;">
    <div style="flex:1;">
        <div class="muted" style="font-size:10px;text-transform:uppercase;letter-spacing:.5px;">Bill To</div>
        <div class="info-block">
            <strong>{{ $invoice->customer->name }}</strong><br>
            @if($invoice->customer->address) {{ $invoice->customer->address }}<br> @endif
            @if($invoice->customer->city) {{ $invoice->customer->city }}@if($invoice->customer->region), {{ $invoice->customer->region }}@endif<br> @endif
            @if($invoice->customer->email) {{ $invoice->customer->email }}<br> @endif
            @if($invoice->customer->phone_primary) {{ $invoice->customer->phone_primary }} @endif
            @if($invoice->customer->tin) <br>TIN: {{ $invoice->customer->tin }} @endif
        </div>
    </div>
    <div style="width:240px;">
        <div class="info-block"><strong>Invoice Date</strong> {{ $invoice->invoice_date->format('d/m/Y') }}</div>
        <div class="info-block"><strong>Due Date</strong> {{ $invoice->due_date->format('d/m/Y') }}</div>
        <div class="info-block"><strong>Type</strong> {{ ucfirst(str_replace('_', ' ', $invoice->invoice_type)) }}</div>
    </div>
</div>

<table class="items">
    <thead>
        <tr>
            <th style="width:55%;">Description</th>
            <th class="num" style="width:10%;">Qty</th>
            <th class="num" style="width:15%;">Unit Price</th>
            <th class="num" style="width:10%;">Discount</th>
            <th class="num" style="width:15%;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->description }}</td>
                <td class="num">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }}</td>
                <td class="num">TZS {{ number_format($item->unit_price, 0) }}</td>
                <td class="num">{{ $item->discount > 0 ? 'TZS ' . number_format($item->discount, 0) : '—' }}</td>
                <td class="num">TZS {{ number_format($item->total, 0) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table style="margin-top:16px;">
    <tr>
        <td style="width:55%;vertical-align:top;">
            @if($invoice->notes)
                <div class="muted" style="font-size:10px;text-transform:uppercase;">Notes</div>
                <div style="font-size:11px;">{{ $invoice->notes }}</div>
            @endif
            @if($bankDetails || $mobileMoney)
                <div style="margin-top:14px;" class="muted">
                    <div style="font-size:10px;text-transform:uppercase;">Payment Instructions</div>
                    @if($bankDetails) <div style="font-size:11px;white-space:pre-line;">{{ $bankDetails }}</div> @endif
                    @if($mobileMoney) <div style="font-size:11px;white-space:pre-line;">{{ $mobileMoney }}</div> @endif
                </div>
            @endif
        </td>
        <td style="width:45%;">
            <table class="totals">
                <tr><td class="label">Subtotal</td><td class="value">TZS {{ number_format($invoice->subtotal, 0) }}</td></tr>
                @if($invoice->discount > 0)
                    <tr><td class="label">Discount</td><td class="value">- TZS {{ number_format($invoice->discount, 0) }}</td></tr>
                @endif
                @if($invoice->tax > 0)
                    <tr><td class="label">Tax</td><td class="value">TZS {{ number_format($invoice->tax, 0) }}</td></tr>
                @endif
                <tr class="grand"><td class="label">Total Due</td><td class="value">TZS {{ number_format($invoice->total, 0) }}</td></tr>
                @if($invoice->amount_paid > 0)
                    <tr><td class="label">Amount Paid</td><td class="value">- TZS {{ number_format($invoice->amount_paid, 0) }}</td></tr>
                    <tr><td class="label" style="font-weight:bold;">Outstanding</td><td class="value" style="color:#dc2626;">TZS {{ number_format($invoice->outstanding_balance, 0) }}</td></tr>
                @endif
            </table>
        </td>
    </tr>
</table>
@endsection