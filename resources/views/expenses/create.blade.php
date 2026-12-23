@extends('layouts.app')
@section('title', 'New Expense')
@section('subtitle', 'Record a business expense')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data">
                @include('expenses._form', ['expense' => $expense])
            </form>
        </div></div>
    </div>
@endsection