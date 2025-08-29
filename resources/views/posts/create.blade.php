@extends('layouts.app')
@section('content')
  <h2>Create Post</h2>
  <form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <input name="title" placeholder="Title" required>
    <textarea name="content" rows="6" placeholder="Content" required></textarea>

    <label>Categories</label>
    <select name="categories[]" multiple>
      @foreach($categories as $c)
        <option value="{{ $c->id }}">{{ $c->name }}</option>
      @endforeach
    </select>

    <label>Tags (comma separated OR multiple inputs if you prefer)</label>
    <input name="tags[]" placeholder="tag1">
    <input name="tags[]" placeholder="tag2">

    <button class="btn" type="submit">Publish</button>
  </form>
@endsection
