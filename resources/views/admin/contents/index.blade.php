@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Contents</h2>

    <a href="{{ route('contents.create') }}" class="btn btn-primary mb-3">Add Content</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Title</th>
            <th>Actions</th>
        </tr>

        @foreach($contents as $content)
        <tr>
            <td>{{ $content->id }}</td>
            <td>{{ $content->category->name }}</td>
            <td>{{ $content->title }}</td>
            <td>
                <a href="{{ route('contents.edit', $content->id) }}" class="btn btn-warning">Edit</a>

                <form method="POST" action="{{ route('contents.destroy', $content->id) }}" style="display:inline;">
                    @csrf 
                    @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    {{ $contents->links() }}
</div>
@endsection
