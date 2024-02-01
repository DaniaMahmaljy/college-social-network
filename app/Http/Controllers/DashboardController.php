<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Major;
use App\Models\Post;

use Illuminate\Support\Facades\Auth;




class DashboardController extends Controller
{
    public function dashboard(){
        $posts = Post::latest()->paginate(6);
        return view('admin.admin-dashboard', ['posts' => $posts]);
    }

    public function users(){
         $users = User::where('activated',1)->paginate(10);
         return view('admin.users', ['users' => $users]);
    }




}
