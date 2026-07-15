<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AllocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allocations = Allocation::OrderBy('id')->get();

        return view('allocation.index',['allocations' => $allocations]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('allocation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $userID = Auth::user()->id;

            $data = $request->validate([
                'depots_id' => 'required',
                'vehicals_id' => 'required',
                'drivers_id' => 'required',
                'helpers_id' => 'required',
                'routes_id' => 'required'
            ]);

            $data['users_id'] = $userID;

            Allocation::create($data);

            return redirect()->route('allocation')->with('success', 'Allocation has been created successfully');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        try{
            $allocation = Allocation::findorFail($id);

            $allocation->delete();

            return redirect()->route('allocation')->with('success','Allocation was deleted successfully');
        }
        catch (\Exception $e){
            $errorMessage = $e->getMessage();
            return back()->with('error','An error occurred: '.$errorMessage);
        }
    }

    public function search(Request $request)
    {
        $depot = $request->integer('depots_id');
        $route = $request->integer('routes_id');

        $query = Allocation::orderBy('id');


        if($depot && $depot != "")
        {
            $query->where('depots_id','=', $depot);
        }

        if($route && $route != "")
        {
            $query->where('routes_id','=', $route);
        }

        $allocations = $query->get();

        return view('allocation.index',['allocations' => $allocations]);
    }
}
