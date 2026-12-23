@extends('layouts.app')
@section('title', 'New Service')
@section('subtitle', 'Add a service to your catalog')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('services.store') }}">
                @include('services._form', ['service' => $service])
            </form>
        </div></div>
    </div>
@endsection