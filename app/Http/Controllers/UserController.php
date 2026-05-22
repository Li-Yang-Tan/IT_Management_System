<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Models\User;

class UserController {
  protected $userService;
  public function __construct(UserService $service) {
    $this->service = $service;
  }
  public function showLogin(){return view('auth.login');}
  public function showRegister(){return view('auth.register');}

  public function register(Request $request) {
    $request->validate([
      'email' => 'email',
      'password' => 'min:6|confirmed',
    ]);

    if ($this->getUser($request->email)) {
      return back()->withErrors([
          'email' => 'Email already exists'
      ])->withInput();
    }

    $this->service->register($request);
    return redirect()->route('login')->with('success', 'Account created successfully!');
  }

  public function login(Request $request) {
    $request->validate([
      'email' => 'email',
    ]);

    if (!$this->getUser($request->email)) {
      return back()->withErrors([
          'email' => 'User do not exist'
      ])->withInput();
    }

    if($this->service->login($request)) {
      return redirect()->route('register')->with('success', 'Account created successfully!');
    }else {
      return back()->withErrors([
          'email' => 'Invalid email address or password'
      ])->withInput();
    }
  }

  private function getUser(string $email) {
    return User::where('email', $email)->exists();
  }
}
