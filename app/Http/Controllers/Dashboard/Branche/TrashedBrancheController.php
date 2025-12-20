<?php

namespace App\Http\Controllers\Dashboard\Branche;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use Illuminate\Http\Request;

class TrashedBrancheController extends Controller
{
    public function index()
    {
        $branches = Branche::onlyTrashed()->paginate(10);
        return view('dashboard.branches.trash.index', compact('branches'));
    }

    public function restored($id)
    {
        $branch = Branche::onlyTrashed()->findOrFail($id);
        $branch->restore();
        return redirect()->back()->with('success', 'Branch restored successfully!');
    }
    public function forceDelete($id)
    {
        $branch = Branche::onlyTrashed()->findOrFail($id);
        $branch->forceDelete();
        return redirect()->back()->with('success', 'Branch permanently deleted successfully!');
    }
}
