@extends('layouts.app')
@section('content')
  @foreach($posts as $post)
    <article class="post">
      <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
      <div class="meta">by {{ $post->author->name ?? 'Unknown' }} | {{ $post->created_at->diffForHumans() }}</div>
      <p>{{ Str::limit($post->content, 200) }}</p>
      <div class="meta">Categories: {{ $post->categories->pluck('name')->join(', ') }}</div>
    </article>
  @endforeach
  {{ $posts->links() }}
@endsection
