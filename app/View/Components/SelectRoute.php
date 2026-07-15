<?php

namespace App\View\Components;

use App\Models\Route;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class SelectRoute extends Component
{
    public Collection $routes;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->routes = Route::orderBy('Route_Number')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.select-route');
    }
}
