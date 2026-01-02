<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Validation\Rule;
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
    public $selectedId;
    public $isEdit = false;
    protected function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'required|string|max:255',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'class_id' => 'required|exists:school_classes,id',
            'nisn' => [
                'required',
                'numeric',
                'digits:10',
                // Perhatikan baris ini: abaikan ID siswa jika sedang dalam mode edit
                Rule::unique('students', 'nisn')->ignore($this->selectedId),
            ],
        ];
    }

    public function render()
    {
        $classes = SchoolClass::has('students')->with(['students' => function ($query) {
            $query->orderBy('first_name', 'asc')->with('studentParent');;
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

    public function openCreate()
    {
        $this->reset(['first_name', 'last_name', 'date_of_birth', 'place_of_birth', 'nisn', 'gender', 'class_id', 'selectedId']);
        $this->resetErrorBag();
        $this->isEdit = false;

        $this->dispatch('open-modal', id: 'classModal');
    }

    public function openDetail($id)
    {
        $student = Student::findOrFail($id);

        $this->first_name = $student->first_name;
        $this->last_name = $student->last_name;
        $this->date_of_birth = $student->date_of_birth;
        $this->place_of_birth = $student->place_of_birth;
        $this->nisn = $student->nisn;
        $this->gender = $student->gender;
        $this->class_id = $student->class_id;
        $this->selectedId = $id;
        $this->isEdit = false;

        $this->dispatch('open-modal', id: 'classDetailModal');
    }

    public function enableEdit()
    {
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        Student::where('id', $this->selectedId)->update([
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

        $this->isEdit = false;

        $this->dispatch('toast', type: 'success', message: 'Siswa berhasil diperbarui');
        $this->dispatch('close-modal');
    }

    public function delete()
    {
        Student::findOrFail($this->selectedId)->delete();

        $this->dispatch('toast', type: 'success', message: 'Siswa berhasil dihapus');
        $this->dispatch('close-modal');
    }
}
