@extends('layouts.app')
@section('title', "Edit: {$customer->name}")
@section('subtitle', 'Update customer information')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @method('PUT')
                    @include('customers._form', ['customer' => $customer])
                </form>
            </div>
        </div>
    </div>
@endsection