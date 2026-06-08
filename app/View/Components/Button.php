<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Button extends Component
{
    public function __construct(
        public string $href    = '#',
        public string $variant = 'accent',
        public string $label   = 'Klik',
    ) {}

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('components.button');
    }
}
