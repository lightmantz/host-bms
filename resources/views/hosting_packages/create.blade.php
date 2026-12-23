@extends('layouts.app')
@section('title', 'New Hosting Package')
@section('subtitle', 'Create a new hosting plan')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('hosting-packages.store') }}">
                    @include('hosting_packages._form', ['package' => $package])
                </form>
            </div>
        </div>
    </div>
@endsection