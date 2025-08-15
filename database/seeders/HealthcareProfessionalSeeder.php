<?php

namespace Database\Seeders;

use App\Models\HealthcareProfessional;
use Illuminate\Database\Seeder;

class HealthcareProfessionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $professionals = [
            [
                'name' => 'Dr. John Smith',
                'specialty' => 'Cardiology',
                'description' => 'Experienced cardiologist with over 15 years of practice in treating heart conditions.',
                'email' => 'john.smith@hospital.com',
                'phone' => '+1234567890',
                'license_number' => 'MD12345',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Sarah Johnson',
                'specialty' => 'Dermatology',
                'description' => 'Board-certified dermatologist specializing in skin cancer detection and treatment.',
                'email' => 'sarah.johnson@hospital.com',
                'phone' => '+1234567891',
                'license_number' => 'MD12346',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Michael Brown',
                'specialty' => 'Orthopedics',
                'description' => 'Orthopedic surgeon with expertise in joint replacement and sports injuries.',
                'email' => 'michael.brown@hospital.com',
                'phone' => '+1234567892',
                'license_number' => 'MD12347',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Emily Davis',
                'specialty' => 'Pediatrics',
                'description' => 'Pediatrician dedicated to providing comprehensive care for children of all ages.',
                'email' => 'emily.davis@hospital.com',
                'phone' => '+1234567893',
                'license_number' => 'MD12348',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Robert Wilson',
                'specialty' => 'Neurology',
                'description' => 'Neurologist specializing in the diagnosis and treatment of neurological disorders.',
                'email' => 'robert.wilson@hospital.com',
                'phone' => '+1234567894',
                'license_number' => 'MD12349',
                'is_active' => true,
            ],
        ];

        foreach ($professionals as $professional) {
            HealthcareProfessional::create($professional);
        }
    }
}
