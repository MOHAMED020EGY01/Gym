<?php

namespace App\Http\Controllers\Dashboard\Branche;

use App\Http\Controllers\Controller;
use App\Models\Branche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LoadModalBrancheController extends Controller
{
    public  function loadModalCreate()
    {
        return view('dashboard.branches.modal.create');
    }

    public function loadModalDelete($id)
    {
        $branch = Branche::findOrFail($id);

        return view('dashboard.branches.modal.delete', compact('branch'));
    }


    public function loadTrashedModalRestored($id)
    {
        $branch = Branche::findOrFail($id);
        return view('dashboard.branches.modal.trashed.restored', compact('branch'));
    }

    public function loadTrashedModalForceDelete($id)
    {
        $branch = Branche::findOrFail($id);
        return view('dashboard.branches.modal.trashed.forceDelete', compact('branch'));
    }
}