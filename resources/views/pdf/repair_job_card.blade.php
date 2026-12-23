@extends('pdf.layout')

@section('title', 'Job Card ' . $repairJob->job_number)

@section('content')
@php
    $businessName = \App\Models\Setting::get('business_name', config('app.name'));
    $businessAddr = \App\Models\Setting::get('business_address');
    $businessPhone = \App\Models\Setting::get('business_phone');
    $businessEmail = \App\Models\Setting::get('business_email');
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
        <div class="h-title">JOB CARD</div>
        <div style="font-family:monospace;font-size:13px;">{{ $repairJob->job_number }}</div>
        <div class="muted" style="margin-top:4px;">
            <span class="badge badge-info">{{ str_replace('_', ' ', $repairJob->status) }}</span>
        </div>
    </div>
</div>

<div style="display:flex;gap:20px;margin-bottom:16px;">
    <div style="flex:1;">
        <div class="muted" style="font-size:10px;text-transform:uppercase;">Customer</div>
        <strong>{{ $repairJob->customer->name }}</strong><br>
        @if($repairJob->customer->phone_primary) {{ $repairJob->customer->phone_primary }}<br> @endif
        @if($repairJob->customer->email) {{ $repairJob->customer->email }} @endif
    </div>
    <div style="width:240px;">
        <div class="info-block"><strong>Received</strong> {{ $repairJob->date_received->format('d/m/Y') }}</div>
        <div class="info-block"><strong>Technician</strong> {{ $repairJob->technician?->name ?? '—' }}</div>
        <div class="info-block"><strong>Est. Completion</strong> {{ $repairJob->estimated_completion_date?->format('d/m/Y') ?? '—' }}</div>
    </div>
</div>

<div style="margin-bottom:14px;">
    <div class="muted" style="font-size:10px;text-transform:uppercase;">Device Information</div>
    <table style="margin-top:4px;">
        <tr><td style="width:140px;color:#64748b;">Device Type</td><td><strong>{{ $repairJob->device_type }}</strong></td></tr>
        <tr><td style="color:#64748b;">Brand / Model</td><td>{{ $repairJob->brand }} {{ $repairJob->model }}</td></tr>
        <tr><td style="color:#64748b;">Serial Number</td><td>{{ $repairJob->serial_number ?? '—' }}</td></tr>
        <tr><td style="color:#64748b;">Accessories</td><td>{{ $repairJob->accessories_received ?? '—' }}</td></tr>
        <tr><td style="color:#64748b;">Physical Condition</td><td>{{ $repairJob->physical_condition ?? '—' }}</td></tr>
    </table>
</div>

<div style="margin-bottom:14px;">
    <div class="muted" style="font-size:10px;text-transform:uppercase;">Reported Problem</div>
    <div style="font-size:12px;">{{ $repairJob->reported_problem }}</div>
</div>

@if($repairJob->diagnosis_notes || $repairJob->repair_notes)
<div style="margin-bottom:14px;">
    <div class="muted" style="font-size:10px;text-transform:uppercase;">Diagnosis & Repair Notes</div>
    @if($repairJob->diagnosis_notes) <div><strong>Diagnosis:</strong> {{ $repairJob->diagnosis_notes }}</div> @endif
    @if($repairJob->repair_notes) <div><strong>Repair:</strong> {{ $repairJob->repair_notes }}</div> @endif
</div>
@endif

@if($repairJob->parts->count())
<div style="margin-bottom:14px;">
    <div class="muted" style="font-size:10px;text-transform:uppercase;">Parts Used</div>
    <table class="items" style="margin-top:4px;">
        <thead>
            <tr><th>Part</th><th class="num">Qty</th><th class="num">Unit</th><th class="num">Total</th></tr>
        </thead>
        <tbody>
            @foreach($repairJob->parts as $p)
                <tr>
                    <td>{{ $p->part_name }}</td>
                    <td class="num">{{ $p->quantity }}</td>
                    <td class="num">TZS {{ number_format($p->unit_price, 0) }}</td>
                    <td class="num">TZS {{ number_format($p->total, 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<table style="margin-top:14px;">
    <tr>
        <td style="width:55%;vertical-align:top;">
            <div class="muted" style="font-size:10px;text-transform:uppercase;">Signature</div>
            <div style="margin-top:40px;border-top:1px solid #cbd5e1;padding-top:4px;font-size:11px;">Customer Signature</div>
        </td>
        <td style="width:45%;">
            <table class="totals">
                <tr><td class="label">Labour</td><td class="value">TZS {{ number_format($repairJob->labor_cost, 0) }}</td></tr>
                <tr><td class="label">Parts</td><td class="value">TZS {{ number_format($repairJob->parts_cost, 0) }}</td></tr>
                <tr class="grand"><td class="label">Total</td><td class="value">TZS {{ number_format($repairJob->repair_cost, 0) }}</td></tr>
            </table>
        </td>
    </tr>
</table>
@endsection