<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
  public function register(Request $request)
  {


    $donnees = $request->validate([
      'first_name' => 'required',
      'last_name' => 'required',
      'email' => 'required|email',
      'password' => 'required|confirmed',
      'phone' => "required"
    ]);
    User::create($donnees);


    return response()->json(['message' => 'Inscription Réussie'], 201);

  }


  public function login(Request $request)
  {
     $request->validate([

      'email' => 'required|email',
      'password' => 'required',
    ]);

    
    $authen = Auth::attempt([
      'email' => $request->email,
      'password' => $request->password
      ]);
      
      if ($authen) {
        $user = Auth::user();


        $token = $user->createToken('Token');
        

      return response()->json(['token' => $token->plainTextToken], 201);
    }

    return response()->json(['message' => 'Authentification échouée'], 401);

  }




  public function me()
  {

  }
  public function refresh()
  {

  }
  public function logout()
  {

  }
}
