<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BookAppointmentRequest;
use App\Models\Appointment;
use App\Models\HealthcareProfessional;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(
 *     name="Appointments",
 *     description="API Endpoints for appointment management"
 * )
 */
class AppointmentController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/appointments",
     *     summary="Book a new appointment",
     *     tags={"Appointments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"healthcare_professional_id","appointment_start_time","appointment_end_time"},
     *             @OA\Property(property="healthcare_professional_id", type="integer", example=1),
     *             @OA\Property(property="appointment_start_time", type="string", format="date-time", example="2024-01-15T10:00:00Z"),
     *             @OA\Property(property="appointment_end_time", type="string", format="date-time", example="2024-01-15T11:00:00Z"),
     *             @OA\Property(property="notes", type="string", example="Regular checkup")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Appointment booked successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Appointment booked successfully"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="appointment", type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="user_id", type="integer", example=1),
     *                     @OA\Property(property="healthcare_professional_id", type="integer", example=1),
     *                     @OA\Property(property="appointment_start_time", type="string", format="date-time"),
     *                     @OA\Property(property="appointment_end_time", type="string", format="date-time"),
     *                     @OA\Property(property="status", type="string", example="booked"),
     *                     @OA\Property(property="notes", type="string", example="Regular checkup")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error or conflict"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     * )
     */
    public function store(BookAppointmentRequest $request): JsonResponse
    {
        $user = $request->user();
        $healthcareProfessionalId = $request->healthcare_professional_id;
        $startTime = Carbon::parse($request->appointment_start_time);
        $endTime = Carbon::parse($request->appointment_end_time);

        // Check for double booking
        $conflictingAppointment = Appointment::where('healthcare_professional_id', $healthcareProfessionalId)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('appointment_start_time', [$startTime, $endTime])
                    ->orWhereBetween('appointment_end_time', [$startTime, $endTime])
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('appointment_start_time', '<=', $startTime)
                            ->where('appointment_end_time', '>=', $endTime);
                    });
            })
            ->first();

        if ($conflictingAppointment) {
            return response()->json([
                'status' => 'error',
                'message' => 'The selected time slot is not available. Please choose a different time.',
            ], 422);
        }

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'healthcare_professional_id' => $healthcareProfessionalId,
            'appointment_start_time' => $startTime,
            'appointment_end_time' => $endTime,
            'notes' => $request->notes,
            'status' => 'booked',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Appointment booked successfully',
            'data' => [
                'appointment' => $appointment->load(['healthcareProfessional']),
            ],
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/appointments",
     *     summary="Get all appointments for the authenticated user",
     *     tags={"Appointments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Filter by appointment status",
     *         required=false,
     *         @OA\Schema(type="string", enum={"booked", "completed", "cancelled"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="List of appointments",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="appointment_start_time", type="string", format="date-time"),
     *                     @OA\Property(property="appointment_end_time", type="string", format="date-time"),
     *                     @OA\Property(property="status", type="string", example="booked"),
     *                     @OA\Property(property="notes", type="string", example="Regular checkup"),
     *                     @OA\Property(property="healthcare_professional", type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="Dr. John Smith"),
     *                         @OA\Property(property="specialty", type="string", example="Cardiology")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = $user->appointments()->with(['healthcareProfessional']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_start_time', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data' => $appointments,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/appointments/{id}",
     *     summary="Get a specific appointment",
     *     tags={"Appointments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Appointment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Appointment details",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="appointment_start_time", type="string", format="date-time"),
     *                 @OA\Property(property="appointment_end_time", type="string", format="date-time"),
     *                 @OA\Property(property="status", type="string", example="booked"),
     *                 @OA\Property(property="notes", type="string", example="Regular checkup"),
     *                 @OA\Property(property="healthcare_professional", type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Dr. John Smith"),
     *                     @OA\Property(property="specialty", type="string", example="Cardiology")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Appointment not found"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $appointment = $request->user()
            ->appointments()
            ->with(['healthcareProfessional'])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $appointment,
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/appointments/{id}",
     *     summary="Cancel an appointment",
     *     tags={"Appointments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Appointment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="cancellation_reason", type="string", example="Schedule conflict")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Appointment cancelled successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Appointment cancelled successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Cannot cancel appointment (within 24 hours)",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="error"),
     *             @OA\Property(property="message", type="string", example="Appointments cannot be cancelled within 24 hours of the scheduled time")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Appointment not found"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     * )
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $appointment = $request->user()
            ->appointments()
            ->where('status', 'booked')
            ->findOrFail($id);

        if (!$appointment->canBeCancelled()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Appointments cannot be cancelled within 24 hours of the scheduled time.',
            ], 422);
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Appointment cancelled successfully',
        ]);
    }

    /**
     * @OA\Patch(
     *     path="/api/appointments/{id}/complete",
     *     summary="Mark an appointment as completed",
     *     tags={"Appointments"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Appointment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Appointment marked as completed",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Appointment marked as completed")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Appointment not found"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated"
     *     )
     * )
     */
    public function complete(Request $request, int $id): JsonResponse
    {
        $appointment = $request->user()
            ->appointments()
            ->where('status', 'booked')
            ->findOrFail($id);

        $appointment->update(['status' => 'completed']);

        return response()->json([
            'status' => 'success',
            'message' => 'Appointment marked as completed',
        ]);
    }
}
