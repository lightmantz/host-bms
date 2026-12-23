@extends('layouts.app')
@section('title', "Edit {$invoice->invoice_number}")
@section('content')
    <div class="mx-auto max-w-5xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                    @method('PUT')
                    @include('invoices._form', ['invoice' => $invoice])
                </form>
            </div>
        </div>
    </div>
@endsection