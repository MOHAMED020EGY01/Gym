<?php
namespace App\Repositories;

use App\Models\Subscriber;

class SubscriberRepository
{

    public $subscriber;
    public function __construct(Subscriber $subscriber)
    {
        $this->subscriber = $subscriber;
    }
    /**
     * Get all subscribers
     * @return \Illuminate\Database\Eloquent\Collection<int, Subscriber>
     */
    public function getAll()
    {
        return $this->subscriber->all();
    }

    /**
     * Check if the subscriber exists
     * @param mixed $id
     * @return object|Subscriber|\Illuminate\Database\Eloquent\Model|\Illuminate\Http\JsonResponse
     */
    public function findOrMessage($id)
    {
        $subscriber = $this->subscriber->where("id", $id)->first();
        if ($subscriber) {
            return $subscriber;
        }
        return response()->json([
            "status" => 404,
            "message" => "Subscriber not found",
        ]);
    }

    /**
     * Store the subscriber
     * @param mixed $data
     * @param mixed $branche_id
     * @return void
     */
    public function store($data, $branche_id): void
    {
        $data['branche_id'] = $branche_id;
        $this->subscriber->create($data);
    }
    /**
     * Update the subscriber
     * @param Subscriber $subscriber
     * @param mixed $data
     * @param mixed $branche_id
     * @return void
     */
    public function update($subscriber, $data, $branche_id): void
    {
        $data['branche_id'] = $branche_id;
        $subscriber->fill($data);
        $subscriber->save();
    }

    /**
     * Delete the subscriber
     * @param Subscriber $subscriber
     * @return void
     */
    public function delete($subscriber)
    {
        $subscriber->delete();
    }
}
