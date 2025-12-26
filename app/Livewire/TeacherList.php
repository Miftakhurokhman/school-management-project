<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Livewire\Component;
use Livewire\WithPagination;

class TeacherList extends Component
{
    use WithPagination;
    
    public $first_name;
    public $last_name;
    public $nip;
    public $gender;
    public $class_id;
    protected $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'nip' => 'required|numeric|digits:10|unique:teachers,nip',
        'gender' => 'required|in:Laki-laki,Perempuan',
        'class_id' => 'required|exists:school_classes,id',
    ];


    public function render()
    {
        $classes = SchoolClass::has('teachers')->with(['teachers' => function ($query) {
            $query->orderBy('first_name', 'asc');
        }])
            ->orderBy('class_name', 'asc')
            ->paginate(1);
        return view('livewire.teacher-list', [
            'classes' => $classes,
            'listClasses' => SchoolClass::orderByRaw(
                "CAST(SUBSTRING(class_name, 7) AS UNSIGNED) ASC"
            )->get(),
        ]);
    }
    
    public function store()
    {
        $this->validate();

        Teacher::create([
            'first_name'      => ucwords(strtolower($this->first_name)),
            'last_name'       => ucwords(strtolower($this->last_name)),
            'nip'             => $this->nip,
            'gender'          => $this->gender,
            'class_id'        => $this->class_id,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $this->reset([
            'first_name',
            'last_name',
            'nip',
            'gender',
            'class_id',
        ]);

        $this->resetPage();

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'Guru berhasil ditambahkan'
        );

        $this->dispatch('close-modal');
    }
}
