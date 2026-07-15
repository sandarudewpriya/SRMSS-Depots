<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class HeaderMain extends Component
{
    public $uCat;
    public $uID;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $user = Auth::user();

        $this->uID = $user->id;
        $this->uCat = $user->Category;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.header-main');
    }
}
