<?php

namespace App\Http\Controllers;

use App\Models\ModuleSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $moduleStatuses = ModuleSetting::getStatusMap();

        return view('home', compact('moduleStatuses'));
    }
}
