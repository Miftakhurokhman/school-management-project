<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use Livewire\Component;

class ClassList extends Component
{
    public function render()
    {
        return view('livewire.class-list', [
            'classes' => SchoolClass::all(),
        ]);
    }
}
