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

  private function getUser(string $email) {
    return User::where('email', $email)->exists();
  }
}
