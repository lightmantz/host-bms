@extends('layouts.app')
@section('title', 'Register Domain')
@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('domains.store') }}">
            @include('domains._form', ['domain' => $domain])
        </form>
    </div></div>
@endsection