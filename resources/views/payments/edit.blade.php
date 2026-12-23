@extends('layouts.app')
@section('title', "Edit {$payment->payment_reference}")
@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('payments.update', $payment) }}">
                    @method('PUT')
                    @include('payments._form', ['payment' => $payment])
                </form>
            </div>
        </div>
    </div>
@endsection