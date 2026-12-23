@extends('layouts.app')
@section('title', "Edit: {$service->name}")
@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('services.update', $service) }}">
                @method('PUT')
                @include('services._form', ['service' => $service])
            </form>
        </div></div>
    </div>
@endsection