@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="posts-container">
    <h2>{{ $post->title }}</h2>
    <p class="post-date">Written on: {{ $post->created_at->format('Y-m-d H:i:s') }}</p>
    <hr style="margin: 1rem 0; border: none; border-top: 1px solid #ddd;">
    <div class="post-body" style="margin-top: 2rem; line-height: 1.8; font-size: 1rem;">
        {!! nl2br(e($post->body)) !!}
    </div>
    <div style="margin-top: 2rem;">
        <a href="{{ route('posts.index') }}" class="btn" style="display: inline-block; color: #007bff;">← Back to Posts</a>
    </div>
</div>
@endsection
