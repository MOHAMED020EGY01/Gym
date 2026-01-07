<?php

namespace App\Http\Controllers\Dashboard\Branche;

use App\Http\Controllers\Controller;
use App\Models\Branche;

class TrashedBrancheController extends Controller
{
    public function index()
    {
        $branches = Branche::onlyTrashed()->paginate(10);
        return view('dashboard.branches.trash.index', compact('branches'));
    }

    public function restored($id)
    {
        $branche = Branche::onlyTrashed()->findOrFail($id);
        $branche->restore();
        return redirect()->back()->with('success', 'Branch restored successfully!');
    }
    public function forceDelete($id)
    {
        $branche = Branche::onlyTrashed()->findOrFail($id);
        if ($branche->Subscribers()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete branch with associated subscribers.');
        }
        if ($branche->employees()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete branch with associated employees.');
        }
        if ($branche->AttendanceRecords()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete branch with associated attendance records.');
        }
        $branche->forceDelete();
        return redirect()->back()->with('success', 'Branch permanently deleted successfully!');
    }
}
