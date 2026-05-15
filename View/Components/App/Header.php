<?php

namespace App\View\Components\App;

use Illuminate\View\Component;

class Header extends Component
{
    public $title;

    public function __construct($title = 'Smart Residence System')
    {
        $this->title = $title;
    }

    public function render()
    {
        return view('components.app.header');
    }
}