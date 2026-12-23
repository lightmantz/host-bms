@extends('layouts.app')
@section('title', "Edit: {$product->name}")
@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('products.update', $product) }}">
                @method('PUT')
                @include('products._form', ['product' => $product])
            </form>
        </div></div>
    </div>
@endsection