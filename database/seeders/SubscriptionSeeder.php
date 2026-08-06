<?php

namespace Database\Seeders;

use App\Models\Subscription;
use Illuminate\Database\Seeder;

final class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $subscriptions = [
            [ 'grade' => 'Primer grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Segundo grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Tercer grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Cuarto grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Quinto grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Sexto grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Septimo grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Octavo grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Noveno grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Decimo grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Onceavo grado', 'price' => random_int(5000, 100000), ],
            [ 'grade' => 'Doceavo grado', 'price' => random_int(5000, 100000), ],
        ];

        foreach ($subscriptions as $subscription) {
            Subscription::firstOrCreate(
                ['grade' => $subscription['grade']],
                $subscription,
            );
        }
    }
}
