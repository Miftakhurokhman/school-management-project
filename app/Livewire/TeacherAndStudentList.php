<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use Livewire\Component;
use Livewire\WithPagination;

class TeacherAndStudentList extends Component
{
    use WithPagination;
    
    public function render()
    {
        $classes = SchoolClass::where(function ($query) {
            $query->has('students')->orHas('teachers');
        })->with([
            'students' => function ($query) {
                $query->orderBy('first_name', 'asc');
            },
            'teachers' => function ($query) {
                $query->orderBy('first_name', 'asc');
            }
        ])->orderBy('class_name', 'asc')
        ->paginate(1);
        
        return view('livewire.teacher-and-student-list', [
            'classes' => $classes,
        ]);
    }
}
