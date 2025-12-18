<?php

namespace App\Http\Controllers\Dashboard\StandardSubscription;

use App\Http\Controllers\Controller;
use App\Models\StandardSubscription;
use Illuminate\Http\Request;

class LoadModalStandardSubscriptionController extends Controller
{
    public function loadModalCreate()
    {
        return view('dashboard.StandardSubscription.modal.create');
    }

    public function loadModalEdit($id)
    {
        $StandardSubscription = StandardSubscription::find($id);
        return view('dashboard.StandardSubscription.modal.edit', compact('StandardSubscription'));
    }

    public function loadModalDelete($id)
    {
        $StandardSubscription = StandardSubscription::find($id);
        return view('dashboard.StandardSubscription.modal.delete', compact('StandardSubscription'));
    }

    //* Load Modal Trashed forceDelete or Restore
    public function loadTrashedModalForceDelete($id)
    {
        $StandardSubscription = StandardSubscription::onlyTrashed()->find($id);
        return view('dashboard.StandardSubscription.trash.modal.forceDelete', compact('StandardSubscription'));
    }

    public function loadTrashedModalRestored($id)
    {
        $StandardSubscription = StandardSubscription::onlyTrashed()->find($id);
        return view('dashboard.StandardSubscription.trash.modal.restored', compact('StandardSubscription'));
    }
}
