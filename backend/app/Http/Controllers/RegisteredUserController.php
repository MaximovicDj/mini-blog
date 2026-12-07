<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Contracts\Auth\StatefulGuard;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Http\Controllers\RegisteredUserController as FortifyRegisteredUserController;

class RegisteredUserController extends Controller
{
    public function store(RegisterRequest $request, CreatesNewUsers $creator, StatefulGuard $guard): RegisterResponse
    {
        $request->replace($request->validated());

        return (new FortifyRegisteredUserController($guard))->store($request, $creator);
    }
}
