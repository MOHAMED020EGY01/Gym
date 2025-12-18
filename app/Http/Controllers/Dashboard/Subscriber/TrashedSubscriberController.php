<?php

namespace App\Http\Controllers\Dashboard\Subscriber;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;

class TrashedSubscriberController extends Controller
{
    public function trashed()
    {
        $subscribers = Subscriber::onlyTrashed()->paginate();
        return view('dashboard.subscriber.trash.index', compact('subscribers'));
    }

    public function restore($id)
    {
        $subscriber = Subscriber::onlyTrashed()->findOrFail($id);

        $subscriber->restore();
        $subscriber->restored_at = now();
        $subscriber->save();
        return redirect()->route('subscriber.trashed')->with('success', 'Subscriber restored successfully.');
    }

    public function forceDelete($id)
    {
        $subscriber = Subscriber::onlyTrashed()->findOrFail($id);
        $subscriber->forceDelete();
        return redirect()->route('subscriber.trashed')->with('success', 'Subscriber deleted permanently.');
    }
}
