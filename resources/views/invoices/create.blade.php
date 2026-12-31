@extends('layouts.app')
@section('title', 'New Invoice')
@section('subtitle', 'Create a new customer invoice')

@section('content')
    <div class="mx-auto max-w-5xl space-y-4">

        {{-- Quick-start banners: pull from a subscription / domain --}}
        <div class="card">
            <div class="card-header">Quick Start (Optional)</div>
            <div class="card-body grid grid-cols-1 gap-3 md:grid-cols-2">
                <div>
                    <p class="mb-2 text-xs text-slate-500">Generate from an existing subscription</p>
                    <form method="GET" action="{{ route('invoices.create') }}" class="flex gap-2">
                        <select name="subscription_id" class="form-select flex-1" required>
                            <option value="">— Pick a subscription —</option>
                            @foreach(\App\Models\Subscription::with('customer', 'package')->whereIn('status', ['active','expiring_soon','expired'])->orderBy('reference')->get() as $sub)
                                <option value="{{ $sub->id }}" @selected(request('subscription_id')==$sub->id)>
                                    {{ $sub->reference }} — {{ $sub->customer->name }} — {{ $sub->package?->name }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn-primary btn-sm"><i class="bi bi-arrow-right"></i> Load</button>
                    </form>
                </div>
                <div>
                    <p class="mb-2 text-xs text-slate-500">Generate from an existing domain</p>
                    <form method="GET" action="{{ route('invoices.create') }}" class="flex gap-2">
                        <select name="domain_id" class="form-select flex-1" required>
                            <option value="">— Pick a domain —</option>
                            @foreach(\App\Models\Domain::with('customer')->orderBy('name')->get() as $dom)
                                <option value="{{ $dom->id }}" @selected(request('domain_id')==$dom->id)>
                                    {{ $dom->full_name }} — {{ $dom->customer->name }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn-primary btn-sm"><i class="bi bi-arrow-right"></i> Load</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('invoices.store') }}">
                    @include('invoices._form', ['invoice' => $invoice, 'prefill' => $prefill ?? null])
                </form>
            </div>
        </div>
    </div>
@endsection