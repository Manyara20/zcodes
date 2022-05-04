<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Blog;


use Illuminate\Http\Request;

class CommentController extends Controller
{

    public function store(Request $request){

        $comment = new Comment;
        $comment->username= $request->get('username');
        $comment->body = $request->get('comment_body');

        $blog = Blog::find($request->get('post_id'));
        $blog->comments()->save($comment);

        return back();
    }

    public function replyStore(Request $request)
    {

        $reply = new Comment;
        // $reply->username = $request->get('username');
        $reply->body = $request->get('comment_body');
        $reply->user()->associate($request->user());
        $reply->parent_id = $request->get('comment_id');

        $blog = Blog::find($request->get('post_id'));
        $blog->comments()->save($reply);

        return back();
    }
}




        