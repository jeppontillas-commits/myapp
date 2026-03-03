@extends('layouts.app')

@section('title', 'Blog - Posts')

@section('content')
<div class="posts-container">
    <h2 class="posts-header">Posts</h2>

    @if($posts->count() > 0)
        @foreach($posts as $post)
            <div class="post-item">
                <a href="{{ route('posts.show', $post) }}" class="post-title">{{ $post->title }}</a>
                <p class="post-body">{{ substr($post->body, 0, 200) }}</p>
                <p class="post-date">Written on: {{ $post->created_at->format('Y-m-d H:i:s') }}</p>
            </div>
        @endforeach
    @else
        <p style="text-align: center; color: #999; padding: 2rem;">No posts yet. <a href="{{ route('posts.create') }}">Create one!</a></p>
    @endif
</div>

<style>
    .posts-container a {
        color: #007bff;
    }
</style>
@endsection
