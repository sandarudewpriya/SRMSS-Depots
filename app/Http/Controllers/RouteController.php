<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $routes = Route::orderBy('Start_Town')->get();

        return view('route.index',['routes' => $routes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('route.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'Route_Number' => 'required',
            'Name' => 'required',
            'Start_Town' => 'required',
            'End_Town' => 'required',
            'Description' => 'required',
            'Total_Distance' => 'required',
            'Map_Link' => 'required'
        ]);

        Route::create($data);

        return redirect()->route('route')->with('success', 'Route has been created successfully');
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
        $route = Route::findorFail($id);

        return view('route.update',['route' => $route]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Route::findorFail($id);

        $request->validate([
            'Route_Number' => 'required',
            'Name' => 'required',
            'Start_Town' => 'required',
            'End_Town' => 'required',
            'Description' => 'required',
            'Total_Distance' => 'required',
            'Map_Link' => 'required'
        ]);

        $data->update([
            'Route_Number' => $request->Route_Number,
            'Name' => $request->Name,
            'Start_Town' => $request->Start_Town,
            'End_Town' => $request->End_Town,
            'Description' => $request->Description,
            'Total_Distance' => $request->Total_Distance,
            'Map_Link' => $request->Map_Link
        ]);

        return redirect()->route('route')->with('success', 'Route: '.$request->Name.' was updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        try{
            $route = Route::findorFail($id);

            $name = $route->Name;

            $route->delete();

            return redirect()->route('route')->with('success','Route: '.$name .' was deleted successfully');
        }
        catch (\Exception $e){
            $errorMessage = $e->getMessage();
            return back()->with('error','An error occurred: '.$errorMessage);
        }

    }

    public function search(Request $request)
    {
        $routeid = $request->integer('routes_id');
        $search = $request->string('search_text');

        $query = Route::orderBy('Start_Town');

        if($routeid && $routeid != "")
        {
            $query->where('id','=',$routeid);
        }
        if($search && $search != "")
        {
            $query->where('Name','LIKE', '%'.$search.'%');
        }

        $routes = $query->get();

        return view('route.index',['routes' => $routes]);
    }
}
