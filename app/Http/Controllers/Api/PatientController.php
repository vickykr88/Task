<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PatientController extends Controller
{
    /**
     * Fetch all registered patients for the frontend dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            // Fetch all patients, ordered by newest first
            $patients = Patient::latest()->get(); 
            
            return response()->json([
                'success' => true,
                'message' => 'Patients retrieved successfully.',
                'data' => $patients
            ], 200);

        } catch (\Exception $e) {
           
            Log::error('Dashboard Fetch Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve patient list. Please try again later.'
            ], 500);
        }
    }

    /**
     * Validate and register a new patient into the clinic database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            // 1. Strict Validation
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|unique:patients,email',
                'phone' => 'required|string|max:15',
                'date_of_birth' => 'required|date',
            ]);

            // 2. Create the record safely
            $patient = Patient::create($validated);

            // 3. Success Response
            return response()->json([
                'success' => true,
                'message' => 'Registration Successful! ' . $patient->full_name,
                'data' => $patient
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; 

        } catch (\Exception $e) {
            // 4. Fallback Error Handling
            Log::error('Patient Registration Crash: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred while saving the patient record.',
            ], 500);
        }
    }
}