<?php

namespace App\Http\Controllers\Testeur;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\TestScenario;
use App\Models\TestExecution;
use App\Models\TestCampaign;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TesteurDashboardController extends Controller
{
    public function index():View
    {
        return view('dashboard.testeur.index');
    }
}