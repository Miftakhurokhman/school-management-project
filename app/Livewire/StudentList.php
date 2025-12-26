<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use App\Models\Student;
use Livewire\Component;
use Livewire\WithPagination;

class StudentList extends Component
{
    use WithPagination;
    public $first_name;
    public $last_name;
    public $date_of_birth;
    public $place_of_birth;
    public $nisn;
    public $gender;
    public $class_id;
    protected $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'date_of_birth' => 'required|date',
        'place_of_birth' => 'required|string|max:255',
        'nisn' => 'required|numeric|digits:10|unique:students,nisn',
        'gender' => 'required|in:Laki-laki,Perempuan',
        'class_id' => 'required|exists:school_classes,id',
    ];

    public function render()
    {
        $classes = SchoolClass::has('students')->with(['students' => function ($query) {
            $query->orderBy('first_name', 'asc');
        }])
            ->orderBy('class_name', 'asc')
            ->paginate(1);
        return view('livewire.student-list', [
            'classes' => $classes,
            'listClasses' => SchoolClass::orderByRaw(
                "CAST(SUBSTRING(class_name, 7) AS UNSIGNED) ASC"
            )->get(),
        ]);
    }

    public function store()
    {
        $this->validate();

        Student::create([
            'first_name'      => ucwords(strtolower($this->first_name)),
            'last_name'       => ucwords(strtolower($this->last_name)),
            'date_of_birth'   => $this->date_of_birth,
            'place_of_birth'  => ucwords(strtolower($this->place_of_birth)),
            'nisn'            => $this->nisn,
            'gender'          => $this->gender,
            'class_id'        => $this->class_id,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $this->reset([
            'first_name',
            'last_name',
            'date_of_birth',
            'place_of_birth',
            'nisn',
            'gender',
            'class_id',
        ]);

        $this->resetPage();

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'Siswa berhasil ditambahkan'
        );

        $this->dispatch('close-modal');
    }
}
