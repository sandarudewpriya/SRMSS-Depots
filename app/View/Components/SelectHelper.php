<?php

namespace App\View\Components;

use App\Models\Helper;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class SelectHelper extends Component
{
    public Collection $helpers;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $query = Helper::whereDoesntHave('allocation')->get();
        $this->helpers = $query;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.select-helper');
    }
}
