@extends('layouts.app')
@section('title', 'New Customer')
@section('subtitle', 'Register a new customer')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('customers.store') }}">
                    @include('customers._form', ['customer' => $customer])
                </form>
            </div>
        </div>
    </div>
@endsection