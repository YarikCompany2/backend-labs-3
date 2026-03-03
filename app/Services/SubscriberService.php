<?php

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Pagination\LengthAwarePaginator;

class SubscriberService {
    public function getAllSubscribers($params): LengthAwarePaginator {
        $query = Subscriber::query()->with('subscriptions');

        $sortField = $params['sort_by'] ?? 'created_at';
        $sortOrder = $params['order'] ?? 'desc';
        $query->orderBy($sortField, $sortOrder);

        return $query->paginate($params['per_page'] ?? 10);
    }

    public function createSubscriber(array $data): Subscriber {
        return Subscriber::create($data);
    }
}