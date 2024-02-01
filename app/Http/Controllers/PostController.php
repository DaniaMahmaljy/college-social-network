<?php

namespace App\Http\Controllers;
use App\Models\Major;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

     public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $posts = Post::paginate(6);
        return view ('post.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $id = Auth::user()->id;

        $user = User::findOrFail($id);
        $majors = Major::all();
        return view('post.create',['majors' => $majors,'user' =>$user]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|min:4|max:255',
            'major_id'       => 'required|numeric|exists:majors,id',
            'featured_image_upload'     => 'required_without:featured_image_url|file|image',
            'content'           => 'required|min:4',
        ]);

        $post = new Post();
        $post->title = $request->title;
        $post->major_id = $request->major_id;

            $image = $request->featured_image_upload;
            $path = $image->store('post-images', 'public');
            $post->featured_image = $path;
        $post->major_id = $request->major_id;
        $post->content = $request->content;
        $post->user_id = Auth::user()->id;
        $post->save();

        return redirect("/posts/{$post->id}");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $post = Post::findOrFail($id);
        $user=$post->user;
            return view('post.show', ['post' => $post,'user'=>$user]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::find($id);
        $post->delete();
        return redirect()->back()->with('success', 'Post has been deleted successfully!');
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
        return view('post.search',['posts' => $post]);
    }
}
