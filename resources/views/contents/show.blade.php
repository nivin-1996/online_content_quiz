@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h2 class="fw-bold mb-3">{{ $content->title }} 1</h2>
        <p class="text-muted mb-4">
            <span class="fw-semibold">{{ $content->category->name ?? 'Uncategorized' }}</span>
        </p>
        <div class="content-body">
            {!! $content->body !!}
        </div>
        <a href="{{ url('/news-feeds') }}" class="btn btn-secondary mt-4">Back to News Feed</a>
    </div>
</div>
@endsection
