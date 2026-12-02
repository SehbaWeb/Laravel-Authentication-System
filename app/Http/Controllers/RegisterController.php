<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function store(Request $request){
        $validated= $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password'=>'required|min:8|confirmed',
        ]);

        $validated['password']=bcrypt ($validated ['password']);
        User::create($validated);
        return redirect('/login');
    }
}
