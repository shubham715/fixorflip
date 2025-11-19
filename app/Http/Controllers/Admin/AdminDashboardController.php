<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
use App\Models\SalarySlip;

class AdminDashboardController extends Controller
{

    /**
     * Display the user's profile form.
     */
    public function index(Request $request)
    {

        return view('admin.dashboard.index', [
            'user' => $request->user()
        ]);
    }

    
}
