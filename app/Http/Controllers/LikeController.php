<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;

class LikeController extends Controller
{
    // like or unlike
    public function likeOrUnlike($id):\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
    {
        $post = Post::find($id);

        if(!$post)
        {
            return response([
                'message' => 'Post not found.'
            ],403); 
        }
        $like = $post->likes()->where(
                'user_id', auth()->user()->id
                 )->first();

       // if not reacted then like
        if(!$like)
        {
            Like::create([
                'post_id' => $id,
                'user_id'=> auth()->user()->id
            ]);

            return response([
                'message'=> 'Liked'
            ],200);
        }

        // remove likes
        $like->delete();

        return response([
            'message'=> 'Dislike'
        ],200);
    }
}
