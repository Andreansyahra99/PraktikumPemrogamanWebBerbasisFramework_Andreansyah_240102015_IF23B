<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('components.card');
    }
}
