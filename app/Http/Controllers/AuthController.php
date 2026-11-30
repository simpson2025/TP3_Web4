<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Validation\Rules\Password;



class AuthController extends Controller
{
  public function register(Request $request)
  {


    $donnees = $request->validate([
      'first_name' => 'required',
      'last_name' => 'required',
      //ne pas permettre deux identifiants (logins) identiques
      // trouver dans la documentation Officielle de Laravel source: https://laravel.com/framework/docs/master/validation       
      // validation mot de passe avec au moin 10 caracteres dont 1 chiffre et 1 lettre
      // trouvé dans la documentation Officielle de Laravel: https://laravel.com/framework/docs/master/validation#validating-passwords     
      'email' => 'required|email|unique:users', 
      'password' => ['required','confirmed', Password::min(10)->letters()->numbers()],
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
    $user = Auth::user();
    return response()->json($user, 200);


  }


  public function refresh()
  {
    $user = Auth::user();
    $user->currentAccessToken()->delete();
    $token = $user->createToken('Token');
    return response()->json(['token' => $token->plainTextToken], 201);
  }


  public function logout()
  {
    $user = Auth::user();
    $user->tokens()->delete();
    return response()->noContent();
  }


}
