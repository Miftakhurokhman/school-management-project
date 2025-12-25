<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use Livewire\Component;
use Livewire\WithPagination;

class StudentList extends Component
{
    use WithPagination;

    public function render()
    {
        $classes = SchoolClass::has('students')->with(['students' => function ($query) {
            $query->orderBy('first_name', 'asc');
        }])
            ->orderBy('class_name', 'asc')
            ->paginate(1);
        return view('livewire.student-list', [
            'classes' => $classes,
        ]);
    }
}
