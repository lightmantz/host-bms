@extends('layouts.app')
@section('title', 'New User')
@section('subtitle', 'Create a system user with role')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('users.store') }}">
                    @include('users._form', ['user' => $user])
                </form>
            </div>
        </div>
    </div>
@endsection