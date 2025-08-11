<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class ShowAllController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscribersQuery = Subscriber::query();
        $subscribersAll = $subscribersQuery->count();
        $branches = Branche::select('id', 'name')->get();
        $query = request();
        if($query->has('name') && !empty($query->query('name'))){
            $subscribersQuery->where('name', 'like', "%{$query->query('name')}%");
        }
        if($query->has('phone') && !empty($query->query('phone'))){
            $subscribersQuery->where('phone', 'like', "%{$query->query('phone')}%");
        }
        if($query->has('gender') && !empty($query->query('gender'))){
            $subscribersQuery->where('gender', $query->query('gender'));
        }
        if($query->has('branche') && !empty($query->query('branche'))){
            $subscribersQuery->where('branche_id', '=',$query->query('branche'));
        }

        $subscribers = $subscribersQuery->with(['branche'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('dashboard.showAll.index', compact('subscribers', 'subscribersAll', 'branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
