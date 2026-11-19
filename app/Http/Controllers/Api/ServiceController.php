<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $perPage = $request->input('per_page', 1);
        $services = Service::paginate($perPage);
        return response()->json($services);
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
            'name'=>['string','required','max:255','unique:services,name'],
            'description'=>['string','nullable'],
            'duration' => ['required', 'integer', 'min:1','max:65535'],
            'price' => ['required', 'numeric', 'min:0'],
            'status'=>['boolean','required']
        ]);
        $service = Service::create($validated);
        return response()->json([
            'message'=>'Service created successfully',
            'data'=>$service
    ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $service = Service::findOrFail($id);
        return response()->json([
            'data'=>$service
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        //
        $service = Service::findOrFail($id);
        $validated = $request->validate([
            'name'=>['string','required','max:255',
            'unique:services,name,'.$service->id],
            'description'=>['string','nullable'],
            'duration' => ['required', 'integer', 'min:1','max:65535'],
            'price' => ['required', 'numeric', 'min:0'],
            'status'=>['boolean','required']
        ]);
        $service->update($validated);
        return response()->json([
            'message'=>'Service updated successfully',
            'data'=>$service
    ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $service = Service::findOrFail($id);
        $service->delete();
        return response()->json(
            ['message'=>"Service deleted successfully"]
        );
    }
}
