<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Badge extends Component
{
    public function __construct(
        public string $color = 'secondary',
        public string $text  = '',
    ) {}

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('components.badge');
    }
}
