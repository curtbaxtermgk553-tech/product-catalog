<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class AuthPageController extends Controller
{
    public function showLogin(): Response
    {
        return Inertia::render('Auth/Login');
    }
}
