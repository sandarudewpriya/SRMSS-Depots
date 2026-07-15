<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('Category')->get();

        return view('admin.index',['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'Name' => 'required',
            'Mobile_Number' => 'required | unique:users,Mobile_Number',
            'Category' => 'required',
            'password' => 'required',
            'depots_id' => 'required'
        ]);

        $user = User::create($data);

        return redirect()->route('admin')->with('success',$data['Name'].' was created');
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
    public function edit(string $id)
    {
        $user = User::findorFail($id);

        return view('admin.update',['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = User::findorFail($id);

        $request->validate([
            'Name' => 'required',
            'Mobile_Number' => 'required',
            'Category' => 'required',
            'depots_id' => 'required'
        ]);

        if($request->password != "")
        {
            $data->update([
                'Name' => $request->Name,
                'Mobile_Number' => $request->Mobile_Number,
                'Category' => $request->Category,
                'password' => $request->password,
                'depots_id' => $request->depots_id
            ]);
        }
        else
        {
            $data->update([
                'Name' => $request->Name,
                'Mobile_Number' => $request->Mobile_Number,
                'Category' => $request->Category,
                'depots_id' => $request->depots_id
            ]);
        }

        return redirect()->route('admin')->with('success', $request->Name.' was updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findorFail($id);

        $name = $user->Name;

        $user->delete();

        return redirect()->route('admin')->with('success','User: '.$name .' was deleted successfully');
    }

    public function search(Request $request)
    {
        $category = $request->string('category');
        $search = $request->string('search_text');

        $query = User::orderBy('id');

        if($category && $category != "")
        {
            $query->where('Category','=',$category);
        }
        if($search && $search != "")
        {
            $query->where('Name','LIKE', '%'.$search.'%')
                ->orwhere('Mobile_Number','LIKE', '%'.$search.'%');
        }

        $users = $query->get();

        return view('admin.index',['users' => $users]);
    }
}
