<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        $posts = Post::with('author','categories','tags')->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create() {
        $categories = Category::all();
        $tags = Tag::all();
        return view('posts.create', compact('categories','tags'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required',
            'categories'=>'array',
            'tags'=>'array',
        ]);

        // temporary: user_id=1, replace with auth()->id() if you set up login
        $post = Post::create(array_merge($data, ['user_id'=>1]));

        if($request->has('categories')) {
            $post->categories()->sync($request->categories);
        }

        if($request->filled('tags')) {
            $tagIds = [];
            foreach($request->tags as $t) {
                $tag = Tag::firstOrCreate(['name'=>$t]);
                $tagIds[] = $tag->id;
            }
            $post->tags()->sync($tagIds);
        }

        return redirect()->route('posts.show', $post);
    }

    public function show(Post $post) {
        $post->load('author','comments.user','categories','tags');
        return view('posts.show', compact('post'));
    }
}
