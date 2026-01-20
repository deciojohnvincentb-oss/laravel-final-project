<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginViewResponse as LoginViewResponseContract;
use Illuminate\Http\Response;

class LoginViewResponse implements LoginViewResponseContract
{
    public function toResponse($request)
    {
        return view('livewire.auth.login');
    }
}
