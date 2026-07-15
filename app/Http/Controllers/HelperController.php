<?php

namespace App\Http\Controllers;

use App\Models\Helper;
use Illuminate\Http\Request;

class HelperController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $helpers = Helper::orderBy('id')->get();

        return view('helper.index',['helpers' => $helpers]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('helper.create');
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

            Helper::create($data);

            return redirect()->route('helper')->with('success', 'Helper: '.$request->Name.' has been created successfully');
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
        $helper = Helper::findorFail($id);

        return view('helper.update',['helper' => $helper]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Helper::findorFail($id);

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

        return redirect()->route('helper')->with('success', 'Helper: '.$request->Name.' has been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $helper = Helper::findorFail($id);

            $name = $helper->Name;

            $helper->delete();

            return redirect()->route('helper')->with('success','Helper: '.$name .' was deleted successfully');
        }
        catch (\Exception $e){
            $errorMessage = $e->getMessage();
            return back()->with('error','An error occurred: '.$errorMessage);
        }
    }

    public function search(Request $request)
    {
        $search = $request->string('search_text');

        $query = Helper::orderBy('id');


        if($search && $search != "")
        {
            $query->where('Name','LIKE', '%'.$search.'%')
                ->orwhere('Mobile_Number','LIKE', '%'.$search.'%');
        }

        $helpers = $query->get();

        return view('helper.index',['helpers' => $helpers]);
    }
}
