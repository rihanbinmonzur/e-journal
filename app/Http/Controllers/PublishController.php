<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublishController extends Controller
{
    // GET /publish: show the page with both forms
    public function show()
    {
        return view('publish');
    }

    // POST /publish: "Submit your work" form
    public function store(Request $request)
    {
        // "submit" error bag, so errors only show under this form
        $request->validateWithBag('submit', [
            'name'      => 'required|string|max:100',
            'sub_email' => 'required|email',
            'title'     => 'required|string|max:200',
            'message'   => 'nullable|string|max:1000',
        ]);

        // TODO: save to the database or send an email here

        return redirect()->route('publish')->with('status', 'Thank you! We received your submission.');
    }

    // POST /publish/login: "Log in" form
    public function login(Request $request)
    {
        // "login" error bag, so errors only show under this form
        $credentials = $request->validateWithBag('login', [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()
            ->withErrors(['email' => 'Email or password is incorrect.'], 'login')
            ->onlyInput('email');
    }
}