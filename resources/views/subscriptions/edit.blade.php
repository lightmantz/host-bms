@extends('layouts.app')
@section('title', 'Edit Subscription')
@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('subscriptions.update', $subscription) }}">
            @method('PUT')
            @include('subscriptions._form', ['subscription' => $subscription])
        </form>
    </div></div>
@endsection