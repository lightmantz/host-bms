@extends('layouts.app')
@section('title', "Edit {$expense->reference}")
@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data">
                @method('PUT')
                @include('expenses._form', ['expense' => $expense])
            </form>
        </div></div>
    </div>
@endsection