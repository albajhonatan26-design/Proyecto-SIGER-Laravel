<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
{
    $user = Auth::user();

    if ($user->can('is-admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->can('is-developer')) {
        return redirect()->route('requirements.assigned');
    }

    if ($user->can('is-leader')) {
        return redirect()->route('requirements.manage');
    }

    if ($user->role === 'auxiliar_operativo') {
        return view('auxiliar-operativo.dashboard');
    }

    abort(403, 'Rol de usuario no autorizado.');
}
}
