<?php

namespace App\View\Components;

use App\Models\Driver;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class SelectDriver extends Component
{
    public Collection $drivers;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $query = Driver::whereDoesntHave('allocation')->get();
        $this->drivers = $query;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.select-driver');
    }
}
