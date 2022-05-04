<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;


class BlogController extends Controller
{
    public function index()
    {
        $posts = Blog::latest()->get();

        $users = User::all();

        return view('dashboard', compact('posts','users'));
    }

    public function blogs()
    {
        $posts = Blog::latest()->paginate(5);

        return view('blogs', compact('posts'));
    }

    public function add_blog()
    {
        $categories = Category::all();
        
        return view('add-blog', compact('categories'));
    }


    public function storeBlog()
    {
        $data = request()->validate([
            'title' => ['required', 'string', 'max:255'],
            // 'author' => ['required', 'string', 'max:255'],
            'full_description' => ['required', 'string'],
            'short_description' => ['required', 'string'],
            'image' => ['required'],
            'category' => ['required', 'string'],
        ]);
        $image = request('image');
        $directory_name = public_path('/uploads/');
        $image_name = $data['image']->getClientOriginalName();
        $imageUrl = $directory_name . Auth::user()->id . $image_name;
        $image_db_name = Auth::user()->id . $image_name;
        $image = Image::make($image)->fit(200, 200)->save($imageUrl);

        $blog = Blog::create([
            'title' => $data['title'],
            'user_id' => Auth::user()->id,
            'full_description' => $data['full_description'],
            'short_description' => $data['short_description'],
            'category' => $data['category'],
            'blog_image' => $image_db_name
        ]);
        return redirect('blogs');
    }
}
