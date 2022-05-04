<?php

namespace App\Http\Controllers;


use App\Models\Blog;
use App\Models\User;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Blog::latest()->paginate(3);

        return view('index', compact('posts'));
    }
    public function contacts()
    {
        return view('contacts');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {

        return view('service');
    }

    public function works()
    {
        return view('works');
    }
    public function blog()
    {
        $posts = Blog::latest()->paginate(6);

        return view('blog', compact('posts'));
    }

    public function show($id)
    {
        $post = Blog::where('id', $id)->firstOrFail();

        $posts = Blog::latest()->paginate(5);

        return view('detail', compact('post', 'posts'));
    }
  
    public function search()
    {
        $key = request()->all();
        $featured = Blog::latest()->paginate(8);
        $key = $key['title'];
        $posts = Blog::where('title', "LIKE", "%$key%")
        ->orWhere('short_description', "LIKE", "%$key%")
        ->orWhere('full_description', "LIKE", "%$key%")
        ->latest()->paginate(5);

        return view('blog', compact("posts", "key"));
    }

    public function profile($id)
    {
        $user = User::where('id', $id)->firstOrFail();

        return view('profile', compact('user'));
    }

    public function users()
    {
        $users = User::all();

        return view('users', compact('users'));
    }
}
