<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriberRequest;
use App\Http\Resources\SubscriberResource;
use App\Services\SubscriberService;
use Illuminate\Http\Request;

class SubscriberController extends Controller {
    public function __construct(protected SubscriberService $service) {}

    public function index(Request $request) {
        $subscribers = $this->service->getAllSubscribers($request->all()); 
        return SubscriberResource::collection($subscribers);
    }

    public function store(StoreSubscriberRequest $request) {
        $subscriber = $this->service->createSubscriber($request->validated());
        return new SubscriberResource($subscriber);
    }

    public function show($id) {
        $subscriber = Subscriber::with('subscriptions')->findOrFail($id);
        return new SubscriberResource($subscriber);
    }
}