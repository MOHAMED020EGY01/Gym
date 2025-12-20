<?php

namespace App\Http\Controllers\Dashboard\dashboard;

use App\Http\Controllers\Chart\ChartController;
use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Employee;
use App\Models\StandardSubscription;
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
        public function trashed(){
            $TotalSubscriber = Subscriber::onlyTrashed()->count();
            $TotalEmployee = Employee::onlyTrashed()->count();
            $TotalBranches = Branche::onlyTrashed()->count();
            $TotalStandardSubscription = StandardSubscription::onlyTrashed()->count();
            return view('dashboard.Trashed',[
                'TotalSubscriber' => $TotalSubscriber,
                'TotalEmployee' => $TotalEmployee,
                'TotalBranches' => $TotalBranches,
                'TotalStandardSubscription' => $TotalStandardSubscription,
            ]);
        }
}
