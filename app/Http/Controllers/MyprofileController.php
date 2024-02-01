<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;



class MyprofileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function myposts (){
        $userPost = auth()->user()->posts;
        return view ('user.myposts', ['posts' => $userPost]);
    }
    public function show($id)
    {
        $userId = Auth::id();
        $user = User::findOrFail($id);
        $userPost = $user->posts;
        return view('myprofile.show', ['user' => $user,'posts' => $userPost,'userId'  =>$userId]);
    }


    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('myprofile.edit', ['user' => $user]);
    }


    public function update(Request $request)
{
    $user = Auth::user();


    $image = $request->image;
    $path = $image->store('images', 'public');
    $user->image = $path;
        $user->save();


    return redirect()->back()->with('success', ' Photo update been added successfully!');
}
}
