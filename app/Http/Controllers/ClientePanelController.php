<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ClientePanelController extends Controller
{
    public function dashboard(): View
    {
        return view('cliente.dashboard');
    }
}
