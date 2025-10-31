<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Handle actions after the user is authenticated.
     */
    protected function authenticated(Request $request, $user)
    {
        // Märgi viimase sisselogimise viis ja aeg
        $user->last_login_method = User::LOGIN_METHOD_PASSWORD;
        $user->last_login_at = now();
        $user->save();
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
