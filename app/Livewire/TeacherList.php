<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Validation\Rule;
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
    public $selectedId;
    public $isEdit = false;
    protected function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'nip' => [
                'required',
                'numeric',
                'digits:10',
                Rule::unique('teachers', 'nip')->ignore($this->selectedId),
            ],
            'gender' => 'required|in:Laki-laki,Perempuan',
            'class_id' => 'required|exists:school_classes,id',
        ];
    }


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

    public function openCreate()
    {
        $this->reset(['first_name', 'last_name', 'nip', 'gender', 'class_id', 'selectedId']);
        $this->resetErrorBag();
        $this->isEdit = false;

        $this->dispatch('open-modal', id: 'classModal');
    }

    public function openDetail($id)
    {
        $teacher = Teacher::findOrFail($id);

        $this->first_name = $teacher->first_name;
        $this->last_name = $teacher->last_name;
        $this->nip = $teacher->nip;
        $this->gender = $teacher->gender;
        $this->class_id = $teacher->class_id;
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

        Teacher::where('id', $this->selectedId)->update([
            'first_name'      => ucwords(strtolower($this->first_name)),
            'last_name'       => ucwords(strtolower($this->last_name)),
            'nip'             => $this->nip,
            'gender'          => $this->gender,
            'class_id'        => $this->class_id,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $this->isEdit = false;

        $this->dispatch('toast', type: 'success', message: 'Guru berhasil diperbarui');
        $this->dispatch('close-modal');
    }

    public function delete()
    {
        Teacher::findOrFail($this->selectedId)->delete();

        $this->dispatch('toast', type: 'success', message: 'Guru berhasil dihapus');
        $this->dispatch('close-modal');
    }
}
