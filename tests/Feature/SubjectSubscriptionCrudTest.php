<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectSubscriptionCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_subjects_crud_workflow(): void
    {
        $response = $this->postJson('/api/subjects', [
            'name' => 'Matemáticas',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Matemáticas');

        $subjectId = $response->json('data.id');

        $this->getJson("/api/subjects/{$subjectId}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Matemáticas');

        $this->putJson("/api/subjects/{$subjectId}", [
            'name' => 'Física',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Física');

        $this->deleteJson("/api/subjects/{$subjectId}")
            ->assertNoContent();
    }

    public function test_subscriptions_crud_workflow(): void
    {
        $response = $this->postJson('/api/subscriptions', [
            'grade' => 'A',
            'price' => 150.50,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.grade', 'A')
            ->assertJsonPath('data.price', '150.50');

        $subscriptionId = $response->json('data.id');

        $this->getJson("/api/subscriptions/{$subscriptionId}")
            ->assertOk()
            ->assertJsonPath('data.grade', 'A');

        $this->putJson("/api/subscriptions/{$subscriptionId}", [
            'grade' => 'B',
            'price' => 200.00,
        ])->assertOk()
            ->assertJsonPath('data.grade', 'B')
            ->assertJsonPath('data.price', '200.00');

        $this->deleteJson("/api/subscriptions/{$subscriptionId}")
            ->assertNoContent();
    }
}
