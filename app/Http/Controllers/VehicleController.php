<?php

namespace App\Http\Controllers;

use App\Models\Vehical;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = Vehical::orderBy('id')->get();

        return view('vehicle.index',['vehicles' => $vehicles]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicle.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $data = $request->validate([
                'Bus_Number' => 'required | unique:vehicals,Bus_Number',
                'Seating_Capacity' => 'required',
                'Service_Date' => 'required',
                'Service_Mileage' => 'required',
                'Licence_Update' => 'required',
                'KM_Per_Litter' => 'required',
                'Engin_Capacity' => 'required'
            ]);

            Vehical::create($data);

            return redirect()->route('vehicle')->with('success', 'Vehicle: '.$request->Bus_Number.' has been created successfully');
        }
        catch (\Exception $e){
            $errorMessage = $e->getMessage();
            return back()->with('error','An error occurred: '.$errorMessage);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $vehicle = Vehical::findorFail($id);

        return view('vehicle.update',['vehicle' => $vehicle]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Vehical::findorFail($id);

        $request->validate([
            'Bus_Number' => 'required',
            'Seating_Capacity' => 'required',
            'Service_Date' => 'required',
            'Service_Mileage' => 'required',
            'Licence_Update' => 'required',
            'KM_Per_Litter' => 'required',
            'Engin_Capacity' => 'required'
        ]);

        $data->update([
            'Bus_Number' => $request->Bus_Number,
            'Seating_Capacity' => $request->Seating_Capacity,
            'Service_Date' => $request->Service_Date,
            'Service_Mileage' => $request->Service_Mileage,
            'Licence_Update' => $request->Licence_Update,
            'KM_Per_Litter' => $request->KM_Per_Litter,
            'Engin_Capacity' => $request->Engin_Capacity
        ]);

        return redirect()->route('vehicle')->with('success', 'Vehicle: '.$request->Bus_Number.' has been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function search(Request $request)
    {
        $search = $request->string('search_text');

        $query = Vehical::orderBy('id');


        if($search && $search != "")
        {
            $query->where('Bus_Number','LIKE', '%'.$search.'%');
        }

        $vehicles = $query->get();

        return view('vehicle.index',['vehicles' => $vehicles]);
    }
}
