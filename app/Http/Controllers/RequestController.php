<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserApproved;



class RequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $users = User::where('activated',0) ->paginate(10);
        return view('request.index', ['users' => $users]);
   }


   public function show($id){
    $user = User::findOrFail($id);

    return view('request.show', ['user' => $user]);
}
public function accept(Request $request ,$id){
   /* $user->update($request->all());

    $user->activated=true;*/
    /*$user->update(['activated' => true]);
    $user->save();
    return redirect("/requests");*/
    $user = User::findOrFail($id);
    $user->activated= true;
    $user->update();
    Mail::to($user->email)->send(new UserApproved($user));

    return redirect("/requests");

}
}
