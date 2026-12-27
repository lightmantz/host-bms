@extends('layouts.app')
@section('title', "Edit: {$user->name}")
@section('subtitle', 'Update user details & role')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @method('PUT')
                    @include('users._form', ['user' => $user])
                </form>
            </div>
        </div>
    </div>
@endsection