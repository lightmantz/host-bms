@extends('layouts.app')
@section('title', 'Edit Domain')
@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('domains.update', $domain) }}">
            @method('PUT')
            @include('domains._form', ['domain' => $domain])
        </form>
    </div></div>
@endsection