<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'Blog')</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family: Arial, Helvetica, sans-serif; max-width:900px;margin:30px auto;padding:0 15px;color:#222}
    header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
    .post{border:1px solid #eee;padding:16px;margin-bottom:14px;border-radius:8px}
    .meta{font-size:0.9rem;color:#666}
    .btn{display:inline-block;padding:8px 12px;background:#007bff;color:#fff;border-radius:6px;text-decoration:none}
    form input, form textarea, select {width:100%;padding:8px;margin-bottom:8px;border:1px solid #ccc;border-radius:4px}
  </style>
</head>
<body>
  <header>
    <h1><a href="{{ url('/') }}">My Blog</a></h1>
    <nav><a class="btn" href="{{ route('posts.create') }}">New Post</a></nav>
  </header>
  @yield('content')
</body>
</html>
