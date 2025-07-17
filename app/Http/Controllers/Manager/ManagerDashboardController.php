<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\TestScenario;
use App\Models\TestExecution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerDashboardController extends Controller
{
    public function index():View
    {
        return view('dashboard.manager.index');
    }
}