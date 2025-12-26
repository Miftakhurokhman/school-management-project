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

    protected $rules = [
        'class_number' => 'required|integer|min:1',
    ];

    public function openCreate()
    {
        $this->reset(['class_number', 'selectedId']);
        $this->resetErrorBag();
        $this->isEdit = false;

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

    public function openStoreModal()
    {
        $this->reset(['class_number', 'selectedId']);
        $this->resetErrorBag();

        $this->dispatch('open-modal', id: 'classModal');
    }

    public function openDetail($id)
    {
        $class = SchoolClass::findOrFail($id);

        $this->class_number = (int) str_replace('Kelas ', '', $class->class_name);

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

        $className = 'Kelas ' . $this->class_number;

        if (
            SchoolClass::where('class_name', $className)
            ->where('id', '!=', $this->selectedId)
            ->exists()
        ) {
            $this->addError('class_number', 'Kelas sudah ada');
            return;
        }

        SchoolClass::where('id', $this->selectedId)
            ->update([
                'class_name' => $className
            ]);

        $this->isEdit = false;

        $this->dispatch('toast', type: 'success', message: 'Kelas berhasil diperbarui');
        $this->dispatch('close-modal');
    }

    public function delete()
    {
        $class = SchoolClass::find($this->selectedId);

        if ($class) {
            // Cek apakah masih ada siswa atau guru di kelas ini
            $hasStudents = $class->students()->exists();
            $hasTeachers = $class->teachers()->exists();

            if ($hasStudents || $hasTeachers) {
                $this->dispatch(
                    'toast',
                    type: 'danger',
                    message: 'Kelas tidak bisa dihapus karena masih memiliki data Siswa atau Guru di dalamnya.'
                );
                $this->dispatch('close-modal');
                return;
            }

            $class->delete();
            $this->dispatch('toast', type: 'success', message: 'Kelas berhasil dihapus');
        } else {
            $this->dispatch('toast', type: 'danger', message: 'Data tidak ditemukan');
        }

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
