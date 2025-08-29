@extends('layouts.app')
@section('content')
  <article class="post">
    <h1>{{ $post->title }}</h1>
    <div class="meta">by {{ $post->author->name }}</div>
    <div>{!! nl2br(e($post->content)) !!}</div>
    <hr>
    <h3>Comments</h3>
    @foreach($post->comments as $comment)
      <div><strong>{{ $comment->user->name }}</strong> — {{ $comment->content }}</div>
    @endforeach
  </article>
@endsection
