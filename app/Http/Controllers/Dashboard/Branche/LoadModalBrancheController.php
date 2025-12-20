<?php

namespace App\Http\Controllers\Dashboard\Branche;

use App\Http\Controllers\Controller;
use App\Models\Branche;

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

    public function loadModalEdit($id)
    {
        $branch = Branche::findOrFail($id);

        return view('dashboard.branches.modal.edit', compact('branch'));
    }


    //* Load Modal Restored  ForceDelete
    public function loadTrashedModalRestored($id)
    {
        $branch = Branche::onlyTrashed()->findOrFail($id);
        return view('dashboard.branches.trash.modal.restored', compact('branch'));
    }

    public function loadTrashedModalForceDelete($id)
    {
        $branch = Branche::onlyTrashed()->findOrFail($id);
        return view('dashboard.branches.trash.modal.forceDelete', compact('branch'));
    }
}
