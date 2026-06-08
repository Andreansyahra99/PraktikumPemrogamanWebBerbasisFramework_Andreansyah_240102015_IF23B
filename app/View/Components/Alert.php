<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert extends Component
{
    public function __construct(
        public string $type    = 'info',
        public string $message = '',
    ) {}

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('components.alert');
    }
}
