<?php

namespace App\View\Components;

use App\Models\Schedule;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TableBusTimeTable extends Component
{
//    public $timetables;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
//        $today = today();
//        $busSchedule = Schedule::with('allocation')
//            ->where('Status','!=','Completed')
//            ->whereDate('Date','=',$today)
//            ->orderBy('Date','asc')
//            ->orderBy('Time','asc')->get()
//            ->sortBy(function ($schedule){
//                return $schedule->allocation->depot->Name;
//            });
//
//
//        $this->timetables = $busSchedule;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.table-bus-time-table');
    }
}
