<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public function __construct(
        public array $items = [],
    ) {}

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('components.breadcrumb');
    }
}
