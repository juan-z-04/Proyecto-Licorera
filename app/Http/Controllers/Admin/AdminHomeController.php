<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;

class AdminHomeController extends Controller
{
      public function index()
    {
        // SOLO muestra la vista con las opciones
        return View('admin.auth.homeAdmin');
    }
}
