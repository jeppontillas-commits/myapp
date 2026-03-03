@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
<div class="form-page">
    <h1>Create Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Title</label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                placeholder="Post 3"
                value="{{ old('title') }}"
                required
            >
            @error('title')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="body">Body</label>
            <textarea 
                id="body" 
                name="body" 
                placeholder="This is another sample Post"
                required
            >{{ old('body') }}</textarea>
            @error('body')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="submit-btn">Submit</button>
    </form>
</div>

<style>
    .error {
        color: #dc3545;
        font-size: 0.85rem;
        display: block;
        margin-top: 0.25rem;
    }
</style>
@endsection
