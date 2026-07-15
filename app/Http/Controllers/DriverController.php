<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drivers = Driver::orderBy('id')->get();

        return view('driver.index',['drivers' => $drivers]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('driver.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $data = $request->validate([
                'Name' => 'required',
                'Mobile_Number' => 'required',
                'Licence_Number' => 'required',
                'Licence_ExDate' => 'required'
            ]);

            Driver::create($data);

            return redirect()->route('driver')->with('success', 'Driver: '.$request->Name.' has been created successfully');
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
        $driver = Driver::findorFail($id);

        return view('driver.update',['driver' => $driver]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Driver::findorFail($id);

        $request->validate([
            'Name' => 'required',
            'Mobile_Number' => 'required',
            'Licence_Number' => 'required',
            'Licence_ExDate' => 'required'
        ]);

        $data->update([
            'Name' => $request->Name,
            'Mobile_Number' => $request->Mobile_Number,
            'Licence_Number' => $request->Licence_Number,
            'Licence_ExDate' => $request->Licence_ExDate
        ]);

        return redirect()->route('driver')->with('success', 'Driver: '.$request->Name.' has been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        try{
            $driver = Driver::findorFail($id);

            $name = $driver->Name;

            $driver->delete();

            return redirect()->route('driver')->with('success','Driver: '.$name .' was deleted successfully');
        }
        catch (\Exception $e){
            $errorMessage = $e->getMessage();
            return back()->with('error','An error occurred: '.$errorMessage);
        }
    }

    public function search(Request $request)
    {
        $search = $request->string('search_text');

        $query = Driver::orderBy('id');


        if($search && $search != "")
        {
            $query->where('Name','LIKE', '%'.$search.'%')
                ->orwhere('Mobile_Number','LIKE', '%'.$search.'%');
        }

        $drivers = $query->get();

        return view('driver.index',['drivers' => $drivers]);
    }
}
