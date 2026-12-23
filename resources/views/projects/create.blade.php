@extends('layouts.app')
@section('title', 'New Project')
@section('subtitle', 'Create a development project')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('projects.store') }}">
                @include('projects._form', ['project' => $project])
            </form>
        </div></div>
    </div>
@endsection