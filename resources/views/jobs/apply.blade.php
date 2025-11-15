@extends('layouts.app')

@section('content')
<div class="container my-5">

    <h3 class="mb-4">Apply for: {{ $job->title }}</h3>

    <form action="{{ route('recruitments.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="job_id" value="{{ $job->id }}">

        <div class="mb-3">
            <label>Your Name</label>
            <input type="text" name="name" class="form-control" required value="{{ auth()->user()->name }}">
        </div>

        <div class="mb-3">
            <label>Your Email</label>
            <input type="email" name="email" class="form-control" required value="{{ auth()->user()->email }}">
        </div>

        <div class="mb-3">
            <label>Your Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Upload CV / File</label>
            <input type="file" name="file" class="form-control" required>
        </div>

        <button class="btn btn-primary px-4">Submit Application</button>
    </form>

</div>
@endsection
