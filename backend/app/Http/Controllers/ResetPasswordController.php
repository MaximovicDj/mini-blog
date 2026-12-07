<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\ResetPasswordRequest;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Contracts\Support\Responsable;
use Laravel\Fortify\Http\Controllers\NewPasswordController;

class ResetPasswordController extends Controller
{
    public function store(ResetPasswordRequest $request, StatefulGuard $guard): Responsable
    {
        $request->replace($request->validated());

        return (new NewPasswordController($guard))->store($request);
    }
}
