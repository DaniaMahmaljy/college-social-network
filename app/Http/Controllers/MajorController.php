<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Major;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class MajorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function create()
    {
        return view('newmajor');

    }
    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|min:4|max:255',
        ]);

        $major = new Major();
        $major->name = $request->name;
        $major->save();

        return redirect()->back()->with('success', 'Major has been added successfully!');
    }

    public function show(Major $major)
    {
        $id = Auth::user()->id;

        $user = User::findOrFail($id);
        return view('showmajors', ['major' => $major , 'user' => $user]);
    }
}
