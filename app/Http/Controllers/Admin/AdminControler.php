<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminControler extends Controller
{

    public function AdminLogOut(Request $request)
    {
       // Return the admin dashboard view
       \Illuminate\Support\Facades\Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
