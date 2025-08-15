<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\HealthcareProfessional;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected HealthcareProfessional $healthcareProfessional;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a user and authenticate
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);

        // Create a healthcare professional
        $this->healthcareProfessional = HealthcareProfessional::factory()->create();
    }

    public function test_user_can_book_appointment()
    {
        $appointmentData = [
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10)->toISOString(),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11)->toISOString(),
            'notes' => 'Regular checkup',
        ];

        $response = $this->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'appointment' => [
                        'id',
                        'user_id',
                        'healthcare_professional_id',
                        'appointment_start_time',
                        'appointment_end_time',
                        'status',
                        'notes',
                    ]
                ]
            ]);

        $this->assertDatabaseHas('appointments', [
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'status' => 'booked',
        ]);
    }

    public function test_user_cannot_book_appointment_in_past()
    {
        $appointmentData = [
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->subDay()->setHour(10)->toISOString(),
            'appointment_end_time' => Carbon::now()->subDay()->setHour(11)->toISOString(),
            'notes' => 'Regular checkup',
        ];

        $response = $this->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(422);
    }

    public function test_user_cannot_book_appointment_with_end_time_before_start_time()
    {
        $appointmentData = [
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(11)->toISOString(),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(10)->toISOString(),
            'notes' => 'Regular checkup',
        ];

        $response = $this->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(422);
    }

    public function test_user_cannot_book_appointment_with_invalid_healthcare_professional()
    {
        $appointmentData = [
            'healthcare_professional_id' => 999,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10)->toISOString(),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11)->toISOString(),
            'notes' => 'Regular checkup',
        ];

        $response = $this->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(422);
    }

    public function test_user_cannot_book_appointment_with_conflicting_time()
    {
        // Create an existing appointment
        Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11),
            'status' => 'booked',
        ]);

        // Try to book overlapping appointment
        $appointmentData = [
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10, 30)->toISOString(),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11, 30)->toISOString(),
            'notes' => 'Regular checkup',
        ];

        $response = $this->postJson('/api/appointments', $appointmentData);

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'The selected time slot is not available. Please choose a different time.',
            ]);
    }

    public function test_user_can_view_their_appointments()
    {
        // Create some appointments
        Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11),
            'status' => 'booked',
        ]);

        $response = $this->getJson('/api/appointments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => [
                        'id',
                        'appointment_start_time',
                        'appointment_end_time',
                        'status',
                        'healthcare_professional',
                    ]
                ]
            ]);
    }

    public function test_user_can_view_specific_appointment()
    {
        $appointment = Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11),
            'status' => 'booked',
        ]);

        $response = $this->getJson("/api/appointments/{$appointment->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'id',
                    'appointment_start_time',
                    'appointment_end_time',
                    'status',
                    'healthcare_professional',
                ]
            ]);
    }

    public function test_user_cannot_view_other_users_appointment()
    {
        $otherUser = User::factory()->create();
        $appointment = Appointment::create([
            'user_id' => $otherUser->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11),
            'status' => 'booked',
        ]);

        $response = $this->getJson("/api/appointments/{$appointment->id}");

        $response->assertStatus(404);
    }

    public function test_user_can_cancel_appointment_with_24_hour_notice()
    {
        $appointment = Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(2)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(2)->setHour(11),
            'status' => 'booked',
        ]);

        $response = $this->deleteJson("/api/appointments/{$appointment->id}", [
            'cancellation_reason' => 'Schedule conflict',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Appointment cancelled successfully',
            ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
            'cancellation_reason' => 'Schedule conflict',
        ]);
    }

    public function test_user_cannot_cancel_appointment_within_24_hours()
    {
        $appointment = Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addHours(12),
            'appointment_end_time' => Carbon::now()->addHours(13),
            'status' => 'booked',
        ]);

        $response = $this->deleteJson("/api/appointments/{$appointment->id}");

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Appointments cannot be cancelled within 24 hours of the scheduled time.',
            ]);
    }

    public function test_user_can_mark_appointment_as_completed()
    {
        $appointment = Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11),
            'status' => 'booked',
        ]);

        $response = $this->patchJson("/api/appointments/{$appointment->id}/complete");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Appointment marked as completed',
            ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'completed',
        ]);
    }

    public function test_user_cannot_mark_cancelled_appointment_as_completed()
    {
        $appointment = Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11),
            'status' => 'cancelled',
        ]);

        $response = $this->patchJson("/api/appointments/{$appointment->id}/complete");

        $response->assertStatus(404);
    }

    public function test_user_can_filter_appointments_by_status()
    {
        // Create appointments with different statuses
        Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->addDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->addDays(1)->setHour(11),
            'status' => 'booked',
        ]);

        Appointment::create([
            'user_id' => $this->user->id,
            'healthcare_professional_id' => $this->healthcareProfessional->id,
            'appointment_start_time' => Carbon::now()->subDays(1)->setHour(10),
            'appointment_end_time' => Carbon::now()->subDays(1)->setHour(11),
            'status' => 'completed',
        ]);

        $response = $this->getJson('/api/appointments?status=booked');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertEquals('booked', $data[0]['status']);
    }
}
