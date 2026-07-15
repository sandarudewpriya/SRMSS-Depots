<?php

namespace App\View\Components;

use App\Models\Allocation;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;


class SelectAllocation extends Component
{
    public Collection $allocations;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->allocations = Allocation::orderBy('depots_id')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.select-allocation');
    }
}
