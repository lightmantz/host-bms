@extends('layouts.app')
@section('title', "Edit: {$package->name}")
@section('subtitle', 'Update hosting plan details')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('hosting-packages.update', $package) }}">
                    @method('PUT')
                    @include('hosting_packages._form', ['package' => $package])
                </form>
            </div>
        </div>
    </div>
@endsection