<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\StudentParent;
use Livewire\Component;
use Livewire\WithPagination;

class ParentList extends Component
{
    use WithPagination;

    public $first_name;
    public $student_id;
    public $last_name;
    public $selectedId;
    public $isEdit = false;

    protected $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'student_id' => 'required|exists:students,id',
    ];

    public function openCreate()
    {
        $this->reset(['first_name', 'last_name', 'student_id', 'selectedId']);
        $this->resetErrorBag();
        $this->isEdit = false;

        $this->dispatch('open-modal', id: 'parentModal');
    }

    public function store()
    {
        $this->validate();


        StudentParent::create([
            'first_name'      => ucwords(strtolower($this->first_name)),
            'last_name'       => ucwords(strtolower($this->last_name)),
            'student_id'      => $this->student_id,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $this->reset([
            'first_name',
            'last_name',
            'student_id',
        ]);

        $this->resetPage();

        $this->dispatch('toast', type: 'success', message: 'Orang tua berhasil ditambahkan');
        $this->dispatch('close-modal');
    }

    public function openStoreModal()
    {
        $this->reset(['first_name', 'last_name', 'student_id', 'selectedId']);
        $this->resetErrorBag();

        $this->dispatch('open-modal', id: 'parentModal');
    }

    public function openDetail($id)
    {
        $parent = StudentParent::findOrFail($id);

        $this->first_name = $parent->first_name;
        $this->last_name = $parent->last_name;
        $this->student_id = $parent->student_id;
        $this->selectedId = $id;
        $this->isEdit = false;

        $this->dispatch('open-modal', id: 'parentDetailModal');
    }

    public function enableEdit()
    {
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        StudentParent::where('id', $this->selectedId)->update([
            'first_name'      => ucwords(strtolower($this->first_name)),
            'last_name'       => ucwords(strtolower($this->last_name)),
            'student_id'      => $this->student_id,
            'updated_at'      => now(),
        ]);

        $this->isEdit = false;

        $this->dispatch('toast', type: 'success', message: 'Orang tua berhasil diperbarui');
        $this->dispatch('close-modal');
    }

    public function delete()
    {
        $parent = StudentParent::find($this->selectedId);

        if ($parent) {
            $parent->delete();
            $this->dispatch('toast', type: 'success', message: 'Orang tua berhasil dihapus');
        } else {
            $this->dispatch('toast', type: 'danger', message: 'Data tidak ditemukan');
        }

        $this->dispatch('close-modal');
    }

    public function render()
    {
        $parents = StudentParent::with('student')->orderBy('first_name', 'asc')->paginate(10);
        return view('livewire.parent-list', [
            'parents' => $parents,
            'listStudents' => Student::orderBy('first_name', 'asc')->get(),

        ]);
    }
}
