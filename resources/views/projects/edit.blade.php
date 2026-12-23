@extends('layouts.app')
@section('title', "Edit {$project->project_reference}")
@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @method('PUT')
                @include('projects._form', ['project' => $project])
            </form>
        </div></div>
    </div>
@endsection