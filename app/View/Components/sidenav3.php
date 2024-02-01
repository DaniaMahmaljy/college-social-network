<?php

namespace App\View\Components;

use Illuminate\View\Component;
use app\Models\User;
use Illuminate\Support\Facades\Auth;

class sidenav3 extends Component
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
        $id = Auth::user()->id;

        $user = User::findOrFail($id);
        return view('components.sidenav3', ['user' => $user]);
    }
}
