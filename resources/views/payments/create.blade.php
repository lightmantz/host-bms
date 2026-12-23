@extends('layouts.app')
@section('title', 'Record Payment')
@section('subtitle', 'Record a customer payment & allocate to invoices')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                @if($openInvoices->isEmpty() && !old('customer_id'))
                    <p class="mb-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-700">
                        Select a customer first to see open invoices.
                    </p>
                @endif
                <form method="POST" action="{{ route('payments.store') }}">
                    @include('payments._form', ['payment' => $payment])
                </form>
            </div>
        </div>
    </div>
@endsection