<?php

namespace App\Http\Controllers\Dashboard\Subscriber;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;

class LoadSubscriberController extends Controller
{
    public function loadModelCreate($branche)
    {
        return view('dashboard.subscriber.modal.ModalCreateSubscriber', [
            'branche' => $branche,
            'gender' => Subscriber::GENDER,
        ]);
    }
    public function loadModelEdit(Subscriber $subscriber)
    {
        return view('dashboard.subscriber.modal.ModalEditSubscriber', [
            'gender' => Subscriber::GENDER,
            'subscriber' => $subscriber
        ]);
    }
    public function loadModelDelete(Subscriber $subscriber)
    {
        return view('dashboard.subscriber.modal.ModalDeleteSubscriber', compact('subscriber'));
    }


    //* Load modal Trashed 

    public function loadModalRestore($id)
    {
        $subscriber = Subscriber::onlyTrashed()->findOrFail($id);
        $id = $subscriber->id;
        return view('dashboard.subscriber.trash.modal.restored', compact('id'));
    }
    public function loadModalForceDelete($id)
    {
        $subscriber = Subscriber::onlyTrashed()->findOrFail($id);
        $id = $subscriber->id;
        return view('dashboard.subscriber.trash.modal.forceDelete', compact('id'));
    }
}
