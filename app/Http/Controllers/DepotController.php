<?php

namespace App\Http\Controllers;

use App\Models\Depot;
use Illuminate\Http\Request;

class DepotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $depots = Depot::orderBy('id')->get();

        return view('depot.index',['depots' => $depots]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('depot.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'Name' => 'required',
            'Town' => 'required',
        ]);

        Depot::create($data);

        return redirect()->route('depot')->with('success', 'Depot '.$request->Name.' has been created successfully');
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
        $depot = Depot::findorFail($id);

        return view('depot.update',['depot' => $depot]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Depot::findorFail($id);

        $request->validate([
            'Name' => 'required',
            'Town' => 'required'
        ]);

        $data->update([
            'Name' => $request->Name,
            'Town' => $request->Town
        ]);

        return redirect()->route('depot')->with('success', 'Depot '.$request->Name.' has been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        try{
            $depot = Depot::findorFail($id);

            $name = $depot->Name;

            $depot->delete();

            return redirect()->route('depot')->with('success','Depot: '.$name .' was deleted successfully');
        }
        catch (\Exception $e){
            $errorMessage = $e->getMessage();
            return back()->with('error','An error occurred: '.$errorMessage);
        }

    }

    public function search(Request $request)
    {
        $depotid = $request->integer('depots_id');
        $search = $request->string('search_text');

        $query = Depot::orderBy('id');

        if($depotid && $depotid != "")
        {
            $query->where('id','=',$depotid);
        }
        if($search && $search != "")
        {
            $query->where('Name','LIKE', '%'.$search.'%');
        }

        $depots = $query->get();

        return view('depot.index',['depots' => $depots]);
    }
}
