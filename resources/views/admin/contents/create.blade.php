@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Add New Content</h2>

    <form method="POST" action="{{ route('contents.store') }}">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input name="title" class="form-control" required>
        </div>

         <select name="category_id" class="border p-2 w-full mb-4" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <div class="mb-3">
            <label>Body</label>
            
            <textarea name="body" id="body" rows="10" class="border p-2 w-full mb-4" placeholder="Write content with images here..." required></textarea>
        </div>

        <button class="btn btn-success">Save</button>
    </form>

</div>
@endsection
