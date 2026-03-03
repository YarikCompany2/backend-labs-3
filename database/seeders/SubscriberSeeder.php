<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscriber;
use App\Models\Subscription;

class SubscriberSeeder extends Seeder
{
    public function run(): void
    {
        Subscriber::factory(20)
            ->hasSubscriptions(3) 
            ->create();
    }
}