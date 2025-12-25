<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use Livewire\Component;

class TeacherList extends Component
{
    public function render()
    {
        $classes = SchoolClass::has('teachers')->with(['students' => function ($query) {
            $query->orderBy('first_name', 'asc');
        }])
            ->orderBy('class_name', 'asc')
            ->paginate(1);
        return view('livewire.teacher-list', [
            'classes' => $classes,
        ]);
    }
}
