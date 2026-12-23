@extends('layouts.app')
@section('title', 'New Repair Job')
@section('subtitle', 'Register a device for repair')

@section('content')
    <div class="mx-auto max-w-5xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('repair-jobs.store') }}">
                @include('repair_jobs._form', ['job' => $job])
            </form>
        </div></div>
    </div>
@endsection