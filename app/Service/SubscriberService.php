<?php
namespace App\Service;

use App\Repositories\SubscriberRepository;

class SubscriberService
{
    private function getValidationRules($subsciber){
        return [
            'name' => 'sometimes|string',
            'phone' => 'sometimes|unique:subscribers,phone,' . $subsciber->id . ',id',
            'Gender' => 'sometimes|in:male,female',
        ];
    }
    private $subsciber;
    public function __construct(SubscriberRepository $subscriberRepository)
    {
        $this->subsciber = $subscriberRepository;
    }

    public function store($data): void
    {
        $this->subsciber->store($data);
    }
    public function update($subsciber, $data): void
    {
        $this->subsciber->update($subsciber, $data);
    }
    public function delete($subsciber): void
    {
        $this->subsciber->delete($subsciber);
    }
}