<?php 
namespace App\Repositories;

use App\Models\Subscriber;

class SubscriberRepository {

    public $subscriber;
    public function __construct(Subscriber $subscriber){
        $this->subscriber = $subscriber;
    }
    /**
     * Summary of getAll
     * @return \Illuminate\Database\Eloquent\Collection<int, Subscriber>
     */
    public function getAll(){
        return $this->subscriber->all();
    }

    /**
     * Summary of getOne
     * @param mixed $id
     * @return Subscriber|Subscriber[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Model
     */
    public function getOne ($id){
        return $this->subscriber->findOrFail($id);
    }

    /**
     * Summary of store
     * @param mixed $data
     * @return void
     */
    public function store($data): void
    {
        $this->subscriber->create($data);
    }
    /**
     * Summary of update
     * @param mixed $id
     * @param mixed $data
     * @return void
     */
    public function update($id, $data): void
    {
        $subscriber = $this->subscriber->findOrFail($id);
        $subscriber->fill($data);
        $subscriber->save();
    }

    /**
     * Summary of delete
     * @param mixed $id
     * @return void
     */
    public function delete ($id){
        $this->getOne($id)->delete();
    }

    
}
