<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = 'admin/dashboard';
    
    /**
     * Determine where to redirect users after login.
     *
     * @return string
     */
    protected function redirectTo()
   {
       $user = auth()->user();
       
       // Check if employee account is active
       if ($user->user_type == 1) {
           if ($user->status != 1) {
               // Logout the user and redirect with error message
               auth()->logout();
               return redirect()->route('login')->withErrors(['error' => 'Your account is disabled.']);
           }
           return '/employee/salary-slips';
       }
       
       return '/admin/dashboard';
   }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
