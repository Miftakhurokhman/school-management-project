<?php

namespace App\Livewire;

use App\Models\SchoolClass;
use Livewire\Component;
use Livewire\WithPagination;

class ClassList extends Component
{
    use WithPagination;

    public $selectedId;
    public $class_number;
    public $isEdit = false;
    public $class_name;

    protected $rules = [
        'class_number' => 'required|integer|min:1',
    ];

    public function openCreate()
    {
        $this->reset(['class_number', 'selectedId']);
        $this->resetErrorBag();

        $this->dispatch('open-modal', id: 'classModal');
    }

    public function store()
    {
        $this->validate();

        $className = 'Kelas ' . $this->class_number;

        if (SchoolClass::where('class_name', $className)->exists()) {
            $this->addError('class_number', 'Kelas sudah ada');
            return;
        }

        SchoolClass::create([
            'class_name' => $className,
        ]);

        $this->resetPage();

        $this->dispatch('toast', type: 'success', message: 'Kelas berhasil ditambahkan');
        $this->dispatch('close-modal');
    }

    public function openDetail($id)
    {
        $class = SchoolClass::findOrFail($id);

        $this->selectedId   = $id;
        $this->class_name   = $class->class_name;
        $this->isEdit       = false;

        $this->dispatch('open-modal', id: 'classDetailModal');
    }

    public function enableEdit()
    {
        $this->isEdit = true;
    }
    public function update()
    {
        $this->validate([
            'class_name' => 'required|string'
        ]);

        SchoolClass::where('id', $this->selectedId)
            ->update(['class_name' => $this->class_name]);

        $this->isEdit = false;

        $this->dispatch('toast', type: 'success', message: 'Kelas berhasil diperbarui');
        $this->dispatch('close-modal');
    }
    public function delete()
    {
        SchoolClass::findOrFail($this->selectedId)->delete();

        $this->dispatch('toast', type: 'success', message: 'Kelas berhasil dihapus');
        $this->dispatch('close-modal');
    }


    public function render()
    {
        return view('livewire.class-list', [
            'classes' => SchoolClass::orderByRaw(
                "CAST(SUBSTRING(class_name, 7) AS UNSIGNED) ASC"
            )->paginate(10),
        ]);
    }
}
