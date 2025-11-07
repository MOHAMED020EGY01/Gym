<?php 
namespace App\Repositories;

use App\Models\Subscriber;

class SubscriberRepository {

    public $subscriberModel;
    public function __construct(Subscriber $subscriber){
        $this->subscriberModel = $subscriber;
    }
    public function getAll(){}

    public function getOne (){

    }

    public function store (){}
    public function update ($request){
        $this->subscriberModel->update($request->all());
    }

    public function delete (){}

    
}
