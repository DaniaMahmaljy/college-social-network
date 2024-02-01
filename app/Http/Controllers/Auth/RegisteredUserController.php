<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Major;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $majors = Major::all();
        return view('auth.register',['majors' => $majors]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'major_id'       => 'required|numeric|exists:majors,id',
            'id_photo'     => 'required|file|image',
            'uni_card_photo'     => 'required|file|image',



        ]);
        if(request()->hasfile('id_photo')){
            $photoName = time().'.'.request()->id_photo->getClientOriginalExtension();
            request()->id_photo->move(public_path('users-images'), $photoName);
        }

        if(request()->hasfile('uni_card_photo')){
            $cardName = time().'.'.request()->uni_card_photo->getClientOriginalExtension();
            request()->uni_card_photo->move(public_path('users-images'), $cardName);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'major_id' => $request->major_id,
            'type'  => false,
            'activated' => false,
            'id_photo' => $photoName ?? NULL,
            'uni_card_photo' => $cardName ?? NULL,


        ]);

       /* if ($request->has('id_photo')) {
            $image = $request->id_photo;
            $path = $image->store('users-images', 'public');
            $user->id_photo = $path;

        }*/
        /*if ($request->hasFile('id_photo')) {
            $image = $request->id_photo->getClientOriginalName();
            $request->id_photo->storeAs('images',$image,'public');
            $user()->update(['id_photo'=>$image]);
            }*/

        event(new Registered($user));

        //Auth::login($user);

        return redirect()->back()->with('success', ' We will review your request within 2 days and provide an update via email.');
    }
}
