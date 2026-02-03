<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
// use Illuminate\Auth\Passwords\PasswordBroker;
// use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register.index', [
            'title' => 'HDNews | Register Page', 
            'titleHeader' => 'Register Page'
        ]);
    }

    public function store(Request $request)
    {
        // return $request->all();
        // $validatedData = $request->validate([
        //     'name' => 'required|max:255',
        //     'username' => ['required','min:6','max:25','unique:users'],
        //     'email' => ['required','email','unique:users'],
        //     'password' => ['required',Password::min(8)->max(50)->letters()->numbers()->symbols()->uncompromised(),]
        // ]);
        $validatedData = $request->validate([
            'name' => 'required|max:150',
            'username' => 'required|max:30|unique:users',
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|min:8|max:50',//,Password::min(8)->letters()->numbers()->symbols()->uncompromised(),]
        ]);
        $validatedData['password'] = Hash::make($validatedData['password']);    
        User::create($validatedData);
        return redirect('/login')->with('registerSuccess','Registration completed, please login!');
    }
}
