<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use App\Models\Schedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Schedule::with('allocation')
            ->where('Status','!=','completed')
            ->where('Status','!=','cancel')
            ->orderBy('Date','asc')
            ->orderBy('Time','asc')->get()
            ->sortBy(function ($schedule){
                return $schedule->allocation->depot->Name;
            });

        $schedules = $query;

        return view('schedule.index',['schedules' => $schedules]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('schedule.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'Date' => 'required',
            'Time' => 'required',
            'Status' => 'required',
            'allocations_id' => 'required'
        ]);

        //dd($data);

        Schedule::create($data);

        return redirect()->route('schedule.create')->with('success', 'Schedule has been created successfully');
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
        $schedule = Schedule::findorFail($id);

        return view('schedule.update',['schedule' => $schedule]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Schedule::findorFail($id);

        $request->validate([
            'Date' => 'required',
            'Time' => 'required',
            'Status' => 'required',
            'allocations_id' => 'required'
        ]);

        $data->update([
            'id' => $request->id,
            'Date' => $request->Date,
            'Time' => $request->Time,
            'Status' => $request->Status,
            'allocations_id' => $request->allocations_id,
        ]);

        return redirect()->route('schedule')->with('success', 'Schedule ID: '.$request->id.' was updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $schedule = Schedule::findorFail($id);

        $name = $schedule->id;

        $schedule->delete();

        return redirect()->route('schedule')->with('success','Schedule Id: '.$name .' was deleted successfully');
    }

    public function search(Request $request)
    {
//        $dates = $request->date('Date');
//
//
//        $query = Schedule::with('allocation')
//            ->where('Status','!=','Completed')
//            ->orderBy('Date','asc')
//            ->orderBy('Time','asc');
//
//        if($dates && $dates != "")
//        {
//            //dump($dates);
//            $query->whereDate('Date','=',$dates);
//        }

        $depot = $request->integer('depots_id');
        $route = $request->integer('routes_id');
        $date = $request->date('Date');

        $query = Schedule::with([
            'allocation.route',
            'allocation.depot',
            'allocation.driver',
            'allocation.helper',
            'allocation.vehical'
        ])
//            ->where('Status', '!=', 'completed')
            ->orderBy('Date', 'asc')
            ->orderBy('Time', 'asc');

        // Filter by date
        if (!empty($date)) {
            $query->whereDate('Date', $date);
        }

        // Filter by depot
        if (!empty($depot)) {
            $query->whereHas('allocation', function ($q) use ($depot) {
                $q->where('depots_id', $depot);
            });
        }

        // Filter by route
        if (!empty($route)) {
            $query->whereHas('allocation', function ($q) use ($route) {
                $q->where('routes_id', $route);
            });
        }

        $schedules = $query->get();

//        $schedules = $query->get()->sortBy(function ($schedule){
//            return $schedule->allocation->depot->Name;
//        });

        return view('schedule.index',['schedules' => $schedules]);
    }


    public function exportPdf()
    {
        $data = Schedule::with('allocation')
            ->where('Status','!=','completed')
            ->where('Status','!=','cancel')
            ->orderBy('Date','asc')
            ->orderBy('Time','asc')->get()
            ->sortBy(function ($schedule){
                return $schedule->allocation->depot->Name;
            });

        $pdf = Pdf::loadView('schedule.schedule-report', compact('data'));

        return $pdf->download('schedule-report.pdf');

        // Preview in browser
        // return $pdf->stream('schedule-report.pdf');
    }

}
