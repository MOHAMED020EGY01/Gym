<?php
namespace App\Service;

use App\Models\Subscriber;
use App\Repositories\SubscriberRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
class SubscriberService
{
    /**
     * Summary of getValidationRules
     * @param Subscriber $subscriber
     * @return array
     */
    private function getValidationRules($subscriber = null)
    {
        return [
            'name' => 'required|string',
            'phone' => 'required|unique:subscribers,phone,' . ($subscriber->id ?? 'NULL'),
            'Gender' => 'required|in:male,female',
        ];
    }
    private $subscriber;

    /**
     * Summary of __construct
     * @param SubscriberRepository $subscriberRepository
     */
    public function __construct(SubscriberRepository $subscriberRepository)
    {
        $this->subscriber = $subscriberRepository;
    }

    /**
     * Summary of store
     * @param mixed $data
     * @return \Illuminate\Http\JsonResponse
     */
    public function store($data, $branche_id)
    {
        //* Validation
        $validator = Validator::make($data, $this->getValidationRules());
        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()->messages(),
            ]);
        }
        //* Create
        $this->subscriber->store($data, $branche_id);

        //* Response
        return response()->json([
            'status' => 201,
            'message' => 'Subscriber created successfully',
            "location" => route('subscriber.index', [$branche_id]),
        ]);
    }

    /**
     * Summary of update
     * @param mixed $subsciber
     * @param mixed $data
     * @return \Illuminate\Http\JsonResponse
     */
    public function update($data, $id)
    {
        //* Get Subscriber
        $subscriber = $this->subscriber->findOrMessage($id);

        //* Validation
        $validator = Validator::make($data, $this->getValidationRules($subscriber));
        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()->messages(),
            ]);
        }

        //* Update
        $branche_id = $subscriber->branche_id;
        $this->subscriber->update($subscriber, $data, $branche_id);

        //* Response
        return response()->json([
            'status' => 202,
            'message' => 'Subscriber updated successfully',
            "location" => route('subscriber.index', [$branche_id]),
        ]);
    }

    /**
     * Summary of delete
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($id)
    {
        $subscriber = $this->subscriber->findOrMessage($id);
        Log::info("before delete");
        $this->subscriber->delete($subscriber);
        Log::info("after delete");
        return response()->json([
            'status' => 203,
            'message' => 'Subscriber deleted successfully',
            "location" => route('subscriber.index', [$subscriber->branche_id]),
        ]);
    }
}