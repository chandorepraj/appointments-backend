<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Stringable;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $perPage = $request->input('per_page', 1);
        $customers = Customer::paginate($perPage);
        return response()->json($customers);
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
            'name'=>['string','max:100','nullable'],
            'phone'=>['string','max:15','required'],
            'address'=>['string','nullable'],
            'email'=>['string','max:100','nullable','unique:customers,email'],
            'status'=>['boolean','required']
        ]);
        $customer = Customer::create($validated);
        return response()->json([
            'message'=>'Customer created successfully',
            'data'=>$customer
    ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $customer = Customer::findOrFail($id);
        return response()->json([
            'data'=>$customer
        ]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $customer = Customer::findOrFail($id);
        $validated = $request->validate([
            'name'=>['string','max:100','nullable'],
            'phone'=>['string','max:15','required'],
            'address'=>['string','nullable'],
            'email'=>['string','max:100','nullable',
            Rule::unique('customers', 'email')->ignore($customer->id)],
            'status'=>['boolean','required']
        ]);
        $customer->update($validated);
        return response()->json([
            'data'=>$customer,
            'message'=>"Customer updated successfully"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return response()->json(
            ['message'=>"Customer deleted successfully"]
        );
    }
}
