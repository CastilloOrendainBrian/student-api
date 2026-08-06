<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentSubjectSubscriptionCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_subscriptions_crud_workflow(): void
    {
        $student = \App\Models\Student::create([
            'name' => 'Ana',
            'last_name' => 'López',
        ]);

        $subscription = \App\Models\Subscription::create([
            'grade' => 'A',
            'price' => 150.50,
        ]);

        $response = $this->postJson('/api/student-subscriptions', [
            'student_id' => $student->id,
            'subscription_id' => $subscription->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.student_id', $student->id)
            ->assertJsonPath('data.subscription_id', $subscription->id);

        $studentSubscriptionId = $response->json('data.id');

        $this->getJson("/api/student-subscriptions/{$studentSubscriptionId}")
            ->assertOk()
            ->assertJsonPath('data.student_id', $student->id);

        $this->putJson("/api/student-subscriptions/{$studentSubscriptionId}", [
            'student_id' => $student->id,
            'subscription_id' => $subscription->id,
        ])->assertOk();

        $this->deleteJson("/api/student-subscriptions/{$studentSubscriptionId}")
            ->assertNoContent();
    }

    public function test_subject_subscriptions_crud_workflow(): void
    {
        $subject = \App\Models\Subject::create([
            'name' => 'Matemáticas',
        ]);

        $subscription = \App\Models\Subscription::create([
            'grade' => 'B',
            'price' => 200.00,
        ]);

        $response = $this->postJson('/api/subject-subscriptions', [
            'subject_id' => $subject->id,
            'subscription_id' => $subscription->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.subject_id', $subject->id)
            ->assertJsonPath('data.subscription_id', $subscription->id);

        $subjectSubscriptionId = $response->json('data.id');

        $this->getJson("/api/subject-subscriptions/{$subjectSubscriptionId}")
            ->assertOk()
            ->assertJsonPath('data.subject_id', $subject->id);

        $this->putJson("/api/subject-subscriptions/{$subjectSubscriptionId}", [
            'subject_id' => $subject->id,
            'subscription_id' => $subscription->id,
        ])->assertOk();

        $this->deleteJson("/api/subject-subscriptions/{$subjectSubscriptionId}")
            ->assertNoContent();
    }
}
