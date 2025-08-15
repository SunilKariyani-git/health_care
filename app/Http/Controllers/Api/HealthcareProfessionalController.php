<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HealthcareProfessional;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Healthcare Professionals",
 *     description="API Endpoints for healthcare professionals"
 * )
 */
class HealthcareProfessionalController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/healthcare-professionals",
     *     summary="Get all available healthcare professionals",
     *     tags={"Healthcare Professionals"},
     *     @OA\Response(
     *         response=200,
     *         description="List of healthcare professionals",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Dr. John Smith"),
     *                     @OA\Property(property="specialty", type="string", example="Cardiology"),
     *                     @OA\Property(property="description", type="string", example="Experienced cardiologist"),
     *                     @OA\Property(property="email", type="string", example="john.smith@hospital.com"),
     *                     @OA\Property(property="phone", type="string", example="+1234567890"),
     *                     @OA\Property(property="license_number", type="string", example="MD12345"),
     *                     @OA\Property(property="is_active", type="boolean", example=true),
     *                     @OA\Property(property="created_at", type="string", format="date-time")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $healthcareProfessionals = HealthcareProfessional::active()
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $healthcareProfessionals,
        ]);
    }
}
