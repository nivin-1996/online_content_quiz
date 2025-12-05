@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Edit Content</h2>

    <form method="POST" action="{{ route('contents.update', $content->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input name="title" class="form-control" value="{{ $content->title }}" required>
        </div>

        <div class="mb-3">
            <label>Body</label>
            <textarea name="body" class="form-control" rows="5" required>{{ $content->body }}</textarea>
        </div>

        <button class="btn btn-success">Update</button>
    </form>

</div>
@endsection
