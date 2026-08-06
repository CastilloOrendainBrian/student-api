<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Subscription;
use App\Models\SubjectSubscription;
use Illuminate\Database\Seeder;

final class SubjectSubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $subjectIds = Subject::pluck('id');

        $subjectSubscription = [];

        foreach (Subscription::all() as $subscription) {

            $quantity = random_int(4, min(6, $subjectIds->count()));

            foreach ($subjectIds->random($quantity) as $subjectId) {
                $subjectSubscription[] = [
                    'subscription_id' => $subscription->id,
                    'subject_id' => $subjectId,
                ];
            }
        }

        foreach ($subjectSubscription as $subscription) {
            SubjectSubscription::firstOrCreate($subscription);
        }
    }
}