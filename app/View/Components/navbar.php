<?php

namespace App\View\Components;

use Illuminate\View\Component;
use app\Models\User;
use Illuminate\Support\Facades\Auth;

class navbar extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        if (Auth::check()){
            $id = Auth::user()->id;

            $user = User::findOrFail($id);
            return view('components.navbar', ['user' => $user]);}
            else {
                return view('components.navbar');
            }
        }
}
