<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;
use App\Models\News;
use App\Models\Major;


class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $posts = Post::/* where('title', 'like', '%post%')-> */orderBy('created_at', 'desc')->get();
        /*foreach ($posts as $post){
            $user=$post->user;
        }*/
        $id = Auth::user()->id;

        $user = User::findOrFail($id);
        $news = News::latest()->take(6)->get();
        $majors= Major::all();
        return view('home', ['posts' => $posts , 'news' => $news, 'majors' => $majors , 'user' => $user]);
   }

   public function search(Request $request){
    // Get the search value from the request
    $search = $request->input('search');

    // Search in the title and body columns from the posts table
    $posts = Post::query()
        ->where('title', 'LIKE', "%{$search}%")
        ->orWhere('content', 'LIKE', "%{$search}%")
        ->get();

    // Return the search view with the resluts compacted
    $id = Auth::user()->id;

        $user = User::findOrFail($id);
    return view('post.search',['posts' => $posts , 'user' => $user]);
}
}
