<?php

namespace App\Http\Controllers\Chart;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    /**
     * Get membership growth data.
     */
    public function getMonthlySubscribers()
    {
        $data = DB::table('subscribers')
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get();
    
        // تحويل رقم الشهر إلى اسم الشهر
        $mapped = $data->map(function ($item) {
            $item->month = date("F", mktime(0, 0, 0, $item->month, 1));
            return $item;
        });
    
        return response()->json($mapped);
    }


    public function getSubscriptionUsage()
{
    $data = DB::table('std_sb_fkeys as link')
        ->join('standard_subscriptions as subs', 'link.standard_subscription_id', '=', 'subs.id')
        ->select('subs.name', DB::raw('COUNT(link.id) as total'))
        ->groupBy('subs.name')
        ->get();

    return response()->json([
        'labels' => $data->pluck('name'),
        'data' => $data->pluck('total')
    ]);
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
