@extends('layouts.app')
@section('title', 'New Subscription')
@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('subscriptions.store') }}">
            @include('subscriptions._form', ['subscription' => $subscription])
        </form>
    </div></div>
@endsection