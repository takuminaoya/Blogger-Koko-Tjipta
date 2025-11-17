<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;


class AuthUser
{
    public static function getId() {
        if(Auth::check()){
            return Auth::user()->id;
        }

        return null;
    }
}
