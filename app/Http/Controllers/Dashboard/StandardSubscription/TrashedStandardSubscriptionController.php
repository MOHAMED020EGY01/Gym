<?php

namespace App\Http\Controllers\Dashboard\StandardSubscription;

use App\Http\Controllers\Controller;
use App\Models\StandardSubscription;


class TrashedStandardSubscriptionController extends Controller
{
    public function trashed()
    {
        $StandardSubscriptions = StandardSubscription::onlyTrashed()->paginate();
        return view('dashboard.StandardSubscription.trash.index', compact('StandardSubscriptions'));
    }

    public function forceDelete($id)
    {
        $StandardSubscriptions = StandardSubscription::onlyTrashed()->findOrFail($id);
        $StandardSubscriptions->forceDelete();
        return redirect()->route('StandardSubscription.trashed')
            ->with('success', 'Standard Subscription permanently deleted successfully');
    }

    public function restore($id)
    {
        $StandardSubscriptions = StandardSubscription::onlyTrashed()->findOrFail($id);
        $StandardSubscriptions->restore();
        return redirect()->route('StandardSubscription.trashed')
            ->with('success', 'Standard Subscription restored successfully');
    }

}
