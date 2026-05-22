<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserService {
  public function register(Request $request){
    User::create([
      'name'     => $request->name,
      'email'    => $request->email,
      'position' => $request->position,
      'password' => Hash::make($request->password)
      ]);
  }

  public function login(Request $request) {
    $user = User::where('email', $request->email)->first();

    if($request && Hash::check($request->password, $user->password)) {
      return true;
    }
    return false;
  }
}
