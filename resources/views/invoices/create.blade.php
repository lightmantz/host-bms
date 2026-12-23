@extends('layouts.app')
@section('title', 'New Invoice')
@section('subtitle', 'Create a new customer invoice')

@section('content')
    <div class="mx-auto max-w-5xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('invoices.store') }}">
                    @include('invoices._form', ['invoice' => $invoice])
                </form>
            </div>
        </div>
    </div>
@endsection