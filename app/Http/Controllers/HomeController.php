<?php

namespace App\Http\Controllers;


use App\Models\Allocation;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $today = today();
        $busSchedule = Schedule::with('allocation')
//            ->where('Status','!=','completed')
            ->whereDate('Date','=',$today)
            ->orderBy('Date','asc')
            ->orderBy('Time','asc')->get()
            ->sortBy(function ($schedule){
                return $schedule->allocation->depot->Name;
            });

        $timetables = $busSchedule;

        return view('home.index',['timetables' => $timetables]);
    }

    public function profile(Request $request)
    {
        $user = Auth::user();
        $id = $request->route('id');

        if($user->id != $id){
            abort(404);
        }

        return view('home.profile',['user' => $user]);
    }


    public function search(Request $request)
    {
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

        $timetables = $query->get();

        return view('home.index', ['timetables' => $timetables]);
    }


}
