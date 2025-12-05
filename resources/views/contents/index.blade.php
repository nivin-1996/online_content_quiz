@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">News Feed 1</h2>

    <div class="row">
        @foreach($contents as $content)
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('news-feeds.show', Crypt::encryptString($content->id)) }}" class="text-decoration-none text-dark">
                                {{ $content->title }}
                            </a>
                        </h5>
                        <p class="text-muted mb-2">
                            {{ $content->category->name ?? 'Uncategorized' }}
                        </p>
                        <p class="card-text text-truncate">{!! Str::limit($content->body, 100) !!}</p>
                        <a href="{{ route('news-feeds.show', Crypt::encryptString($content->id)) }}" class="btn btn-sm btn-primary">Read More</a>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>
@endsection

