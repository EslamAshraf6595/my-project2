<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    protected $fillable = ['user_id','title','content'];

    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function categories() {
        return $this->belongsToMany(Category::class); // category_post
    }
    public function tags() {
        return $this->belongsToMany(Tag::class); // post_tag
    }
    public function comments() {
        return $this->hasMany(Comment::class);
    }
}