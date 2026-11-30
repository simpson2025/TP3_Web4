<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{

    use RefreshDatabase;



    public function test_register_succes()
    {

        $json = [
            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luiiiis123',
            'password_confirmation' => 'Luiiiis123',
            'phone' => '4389690236'
        ];



        $reponse = $this->postJson('/api/signup', $json);


        $donnees = ['email' => 'cons@hotmail.com'];

        $this->assertDatabaseHas('users', $donnees);

        $reponse->assertStatus(201);


    }

    public function test_register_passwordCourt()
    {
        $json = [
            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis1',
            'password_confirmation' => 'Luis1',
            'phone' => '4389690236'
        ];

        $reponse = $this->postJson('/api/signup', $json);


        $reponse->assertStatus(422);


    }

    public function test_register_passwordPasDeChiffre()
    {
        $json = [
            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luisssssssssss',
            'password_confirmation' => 'Luisssssssssss',
            'phone' => '4389690236'
        ];

        $reponse = $this->postJson('/api/signup', $json);


        $reponse->assertStatus(422);


    }


    public function test_register_passwordConfirmationIncorrecte()
    {
        $json = [
            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis12345678',
            'password_confirmation' => 'Luis123456789',
            'phone' => '4389690236'
        ];

        $reponse = $this->postJson('/api/signup', $json);


        $reponse->assertStatus(422);


    }



    public function test_register_EmailIdentiqueTrouve()
    {
        $json = [
            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis12345678',
            'password_confirmation' => 'Luis12345678',
            'phone' => '4389690236'
        ];



        $reponse = $this->postJson('/api/signup', $json);

        $donnees = ['email' => 'cons@hotmail.com'];

        $this->assertDatabaseHas('users', $donnees);

        $reponse->assertStatus(201);


        $reponse = $this->postJson('/api/signup', $json);

        $donnees = ['email' => 'cons@hotmail.com'];

        $this->assertDatabaseHas('users', $donnees);



        $reponse->assertStatus(422);


    }
    // Ici j'ai demandé de l'aide à ChatGPT
// Je voulais tester la méthode login() mais j'avais un peu de difficulté
// J'avais déjà inséré les données dans la BD en mémoire, // mais je ne savais pas comment tester la connexion.
// Finalement il suffisait juste d'envoyer une deuxième requête

    public function test_loguin_succes()
    {

        $json = [

            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789',
            'password_confirmation' => 'Luis123456789',
            'phone' => '4389690236'
        ];



        $reponse = $this->postJson('/api/signup', $json);
        $reponse->assertStatus(201);

        $donnees = [
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789'
        ];

        $reponse = $this->postJson('/api/signin', $donnees);



        $reponse->assertStatus(201);


    }



    public function test_loguin_MotPassIncorrect()
    {

        $json = [

            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789',
            'password_confirmation' => 'Luis123456789',
            'phone' => '4389690236'
        ];



        $reponse = $this->postJson('/api/signup', $json);
        $reponse->assertStatus(201);

        $donnees = [
            'email' => 'cons@hotmail.com',
            'password' => 'Luis1234567810'
        ];

        $reponse = $this->postJson('/api/signin', $donnees);



        $reponse->assertStatus(401);


    }


    public function test_loguin_ChampVide()
    {

        $json = [

            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789',
            'password_confirmation' => 'Luis123456789',
            'phone' => '4389690236'
        ];



        $reponse = $this->postJson('/api/signup', $json);
        $reponse->assertStatus(201);

        $donnees = [
            'email' => '',
            'password' => ''
        ];

        $reponse = $this->postJson('/api/signin', $donnees);



        $reponse->assertStatus(422);


    }


    public function test_loguin_CompteInexistant()
    {

        $json = [

            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789',
            'password_confirmation' => 'Luis123456789',
            'phone' => '4389690236'
        ];



        $reponse = $this->postJson('/api/signup', $json);
        $reponse->assertStatus(201);

        $donnees = [
            'email' => 'spiderman@hotmail.com',
            'password' => 'Luis123456789'
        ];

        $reponse = $this->postJson('/api/signin', $donnees);



        $reponse->assertStatus(401);

    }


    public function test_logout_succes()
    {

        $json = [

            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789',
            'password_confirmation' => 'Luis123456789',
            'phone' => '4389690236'
        ];



        $reponse = $this->postJson('/api/signup', $json);
        $reponse->assertStatus(201);

        $donnees = [
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789'
        ];

        $reponse = $this->postJson('/api/signin', $donnees);



        $reponse->assertStatus(201);




        $reponse = $this->postJson('/api/signout', $json);

        $reponse->assertNoContent();





    }


    public function test_logout_NonAuthentifie()
    {


        $reponse = $this->postJson('/api/signout');

        $reponse->assertStatus(401);


    }

    // Ici j'ai demandé de l'aide à ChatGPT
//maintenant ici! je suis un peux bloqué j'ai recouperé le token avec assertDatabaseHas mais 
//  je conais pas exactement la syntaxes pour vierifier la suppression du token 

    public function test_logout_SuppressionDeToken()
    {
        $json = [
            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789',
            'password_confirmation' => 'Luis123456789',
            'phone' => '4389690236'
        ];


        $reponse = $this->postJson('/api/signup', $json);
        $reponse->assertStatus(201);



        $donnees = [
            'email' => 'cons@hotmail.com',
            'password' => 'Luis123456789'
        ];

        $reponse = $this->postJson('/api/signin', $donnees);
        $reponse->assertStatus(201);


        // Récupération du token
        $token = $reponse->json('token');


        // Vérifier que le token existe avant le logout
        $this->assertDatabaseCount('personal_access_tokens', 1);


        // Déconnexion
        $reponse = $this->withToken($token)->postJson('/api/signout');

        $reponse->assertNoContent();


        // Vérifier que le token a été supprimé
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }



    public function test_throttling()
    {



        $json = [
            'first_name' => 'Luis',
            'last_name' => 'cons',
            'email' => 'cons@hotmail.com',
            'password' => 'Luis1',
            'password_confirmation' => 'Luis1',
            'phone' => '4389690236'
        ];

        $reponse = $this->postJson('/api/signup', $json);
        $reponse = $this->postJson('/api/signup', $json);
        $reponse = $this->postJson('/api/signup', $json);
        $reponse = $this->postJson('/api/signup', $json);
        $reponse = $this->postJson('/api/signup', $json);
        $reponse->assertStatus(422);

        $reponse = $this->postJson('/api/signup', $json);

        $reponse->assertStatus(429);



    }







}
