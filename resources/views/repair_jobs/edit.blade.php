@extends('layouts.app')
@section('title', "Edit {$job->job_number}")
@section('content')
    <div class="mx-auto max-w-5xl">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('repair-jobs.update', $job) }}">
                @method('PUT')
                @include('repair_jobs._form', ['job' => $job])
            </form>
        </div></div>
    </div>
@endsection