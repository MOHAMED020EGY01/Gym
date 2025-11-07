<?php

namespace App\Http\Controllers\Dashboard\dashboard;

use App\Http\Controllers\Chart\ChartController;
use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $TotalMember = Subscriber::select('id')->count();
       // $Total
        $Totalbranches = Branche::select('id')->get()->count();

        return view("dashboard.Home",[
            'TotalMember' => $TotalMember,
            'Totalbranches' => $Totalbranches,
        ]);
    }
    public function getTimeSubscribers(string $time = "All_time"){
        if($time == "All_time"){
           $data = (new ChartController())->getMonthlySubscribers();
           return $data;
        }
        if($time == "Month"){
            
        }
    }
}
