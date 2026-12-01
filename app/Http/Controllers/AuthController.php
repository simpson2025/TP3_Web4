<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Validation\Rules\Password;

use OpenApi\Attributes as OA;

class AuthController extends Controller
{



  #[OA\Post(
    path: "/api/signup",
    summary: "Inscription Utilisateur - Maximum 5 requêtes  par minute",
    tags: ["Authentification"],
    requestBody: new OA\RequestBody(
      required: true,
      content: [
        new OA\JsonContent(
          required: ["first_name", "last_name", "email", "password", "password_confirmation", "phone"],
          properties: [
            new OA\Property(property: "first_name", type: "string", example: "Jhon"),
            new OA\Property(property: "last_name", type: "string", example: "Lenon"),
            new OA\Property(property: "email", type: "string", example: "Lenon@gmail.com"),
            new OA\Property(property: "password", type: "string", example: "Lenon123456789"),
            new OA\Property(property: "password_confirmation", type: "string", example: "Lenon123456789"),
            new OA\Property(property: "phone", type: "string", example: "4181234567")
          ]
        )
      ]
    ),

    responses: [
      new OA\Response(
        response: "201",
        description: "Inscription reussie"
      ),
      new OA\Response(
        response: "422",
        description: "Données invalides"
      ),
      new OA\Response(
        response: "429",
        description: "Trop de  requêtes "
      )
    ]
  )]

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
      'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
      'phone' => "required"
    ]);
    User::create($donnees);


    return response()->json(['message' => 'Inscription Réussie'], 201);

  }





  #[OA\Post(
    path: "/api/signin",
    summary: "Connexion utilisateur - Maximum 5 requêtes  par minute",
    tags: ["Authentification"],
    requestBody: new OA\RequestBody(
      required: true,
      content: [
        new OA\JsonContent(
          required: ["email", "password"],
          properties: [
            new OA\Property(property: "email", type: "string", example: "Lenon@gmail.com"),
            new OA\Property(property: "password", type: "string", example: "Lenon123456789")
          ]
        )
      ]
    ),
    responses: [
      new OA\Response(
        response: "201",
        description: "Connexion réussie"
      ),
      new OA\Response(
        response: "401",
        description: "Authentification echouée"
      ),
      new OA\Response(
        response: "422",
        description: "Données  invalides"
      ),
      new OA\Response(
        response: "429",
        description: "Trop de  requêtes"
      )
    ]
  )]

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


  #[OA\Get(
    path: "/api/me",
    summary: "Information de l'utilisateur - Maximum 5 requêtes  par minute",
    tags: ["Authentification"],
    responses: [
      new OA\Response(
        response: "200",
        description: "OK"
      ),
      new OA\Response(
        response: "401",
        description: "Utilisateur non  authentifié"
      ),
      new OA\Response(
        response: "429",
        description: "Trop de requêtes"
      )
    ]
  )]

  public function me()
  {
    $user = Auth::user();
    return response()->json($user, 200);


  }




  #[OA\Post(
    path: "/api/refresh",
    summary: "Renouveler le token de l'utilisateur - Maximum 5 requêtes  par minute",
    tags: ["Authentification"],
    responses: [
      new OA\Response(
        response: "201",
        description: "Nouveau token créé"
      ),
      new OA\Response(
        response: "401",
        description: "Utilisateur non authentifié"
      ),
      new OA\Response(
        response: "429",
        description: "Trop de requêtes"
      )
    ]
  )]

  public function refresh()
  {
    $user = Auth::user();
    $user->currentAccessToken()->delete();
    $token = $user->createToken('Token');
    return response()->json(['token' => $token->plainTextToken], 201);
  }




  #[OA\Post(
    path: "/api/signout",
    summary: "Déconnexion de l'utilisateur - Maximum 5 requêtes  par minute",
    tags: ["Authentification"],
    responses: [
      new OA\Response(
        response: "204",
        description: "Déconnexion réussie"
      ),
      new OA\Response(
        response: "401",
        description: "Utilisateur non authentifié"
      ),
      new OA\Response(
        response: "429",
        description: "Trop de requêtes"
      )
    ]
  )]

  public function logout()
  {
    $user = Auth::user();
    $user->tokens()->delete();
    return response()->noContent();
  }


}
