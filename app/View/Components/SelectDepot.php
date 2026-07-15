<?php

namespace App\View\Components;

use App\Models\Depot;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class SelectDepot extends Component
{
    public Collection $depots;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->depots = Depot::orderBy('Name')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.select-depot');
    }
}
