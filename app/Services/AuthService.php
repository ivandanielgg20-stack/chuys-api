<?php

namespace App\Services;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    //crear usuario con rol de ciente y su perfil de cliente en una sola transaction;

   public function registrarCliente(array $datos): array{
       $resultado= DB::transaction(function () use ($datos) {
           $user = User::create([
               'name' => $datos['name'],
               'email' => $datos['email'],
               'password' => $datos['password'],
               'rol' => User::ROL_CLIENTE,
           ]);
           $direccion = null;
           if (isset($datos['direccion'])) {
               $direccion = $datos['direccion'];

           }
           Cliente::create([
               'user_id' => $user->id,
               'telefono' => $datos['telefono'],
               'direccion' => $direccion,
               'puntos' => 0,

           ]);
           return $user;
       });

           $resultado->load('cliente');
           $token = $resultado -> createToken('app')->plainTextToken;
           return [
               'user' => $resultado,
               'token' => $token,

           ];
       }

           //valida las credenciales. si son correctas regresa usuario y token, si no regresa null;
           public function login(string $email, string $password): ?array{
               $user = User::where('email', $email)->first();
               if($user === null){
                   return null;

               }
               if(!Hash::check($password, $user->password)){
                   return null;

               }
               $user->load('cliente');
               $token = $user->createToken('app')->plainTextToken;
               return [
                   'user' => $user,
                   'token' => $token,

               ];

           }
           //elimina solo el token con el que se hizo la peticion
        public function logout(User $user): void{
            $user->currentAccessToken()->delete();

       }


}
