@extends('layouts.app')

@section('header')
<h2>Admin Dashboard</h2>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-success">Manage Categories</a>
    <a href="{{ route('admin.contents.index') }}" class="btn btn-primary">Manage Contents</a>
    <a href="{{ route('admin.quizzes.index') }}" class="btn btn-success">Manage Quizzes</a>
</div>
@endsection
