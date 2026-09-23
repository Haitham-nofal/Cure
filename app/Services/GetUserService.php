<?php 

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;

class GetUserService{
    public function authUser(User $user ){
 
    $authUser = auth('api')->user();

    if (!$authUser) {
        throw new AuthenticationException('Unauthenticated.');
    }
    if (!$user) {
        throw new \InvalidArgumentException('User not provided.');
    }
    if ($authUser->id !== $user->id) {
        throw new AuthorizationException('You are not authorized to perform this action.');
    }

    return $authUser;

    }

        public function userData($data ){
            if(!$data){
                return "Data Not Found";
            }
            
        }
}
