<?php

namespace Database\Seeders;

use App\Models\StudentSubscription;
use Illuminate\Database\Seeder;

final class StudentSubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $studentSubscriptions = [];

        for ($subscription = 1; $subscription <= 12; $subscription++) {
            $start = (($subscription - 1) * 8) + 1;
            $fin = $subscription * 8;

            for ($student = $start; $student <= $fin; $student++) {
                $studentSubscriptions[] = [
                    'student_id' => $student,
                    'subscription_id' => $subscription,
                ];
            }

        }

        foreach ($studentSubscriptions as $studentSubscription) {
            StudentSubscription::firstOrCreate($studentSubscription);
        }
    }
}
