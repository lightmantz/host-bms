@extends('layouts.app')
@section('title', 'New Product')
@section('subtitle', 'Add a product to inventory')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('products.store') }}">
                @include('products._form', ['product' => $product])
            </form>
        </div></div>
    </div>
@endsection