<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $perPage = $request->input('per_page', 1);
        $appointments = Appointment::with('service','customer')->paginate(10);
        return response()->json($appointments);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'customer_id'=>['integer','required','exists:customers,id'],
            'service_id'=>['integer','required','exists:services,id'],
            'start_time'=>['required','date_format:H:i'],
            'end_time'=>['required','date_format:H:i','after:start_time'],
            'appointment_date'=>['required','date','after_or_equal:today'],
            'status' => ['required', 'in:Pending,Confirmed,Completed,Cancelled'],
            'notes' => ['nullable', 'string'],
        ]);
        $appointment = Appointment::create($validated);
        return response()->json([
            'message'=>'Service created successfully',
            'data'=>$appointment
    ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $appointment = Appointment::findOrFail($id);
        return response()->json([
            'data'=>$appointment
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $appointment = Appointment::findOrFail($id);
        $validated = $request->validate([
            'customer_id'=>['integer','required','exists:customers,id'],
            'service_id'=>['integer','required','exists:services,id'],
            'start_time'=>['required','date_format:H:i'],
            'end_time'=>['required','date_format:H:i','after:start_time'],
            'appointment_date'=>['required','date'],
            'status' => ['required', 'in:Pending,Confirmed,Completed,Cancelled'],
            'notes' => ['nullable', 'string'],
        ]);
        $appointment->update($validated);
        return response()->json([
            'message'=>'Appointment updated successfully',
            'data'=>$appointment
    ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();
        return response()->json(
            ['message'=>"Appointment deleted successfully"]
        );
    }
    //appointments count
    public function counts() 
    {
        return response()->json([
            'total'=>Appointment::count(),
            'today'=>Appointment::whereDate('appointment_date',today())->count(),
            'pending'=>Appointment::where('status','Pending')->count(),
            'completed'=>Appointment::where('status','Completed')->count()
        ]
        ); 
    }
}
