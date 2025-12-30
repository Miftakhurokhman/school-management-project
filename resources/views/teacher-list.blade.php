@extends('main-layout')

@section('title', 'Daftar Guru')

@section('content')
    <div class="d-flex justify-content-between mb-4">
        <div>
            <h4 class="pageTitleAdmin mb-0 text-black">Daftar Guru</h4>
            <h6 class="d-none d-md-block m-0 descMenuAdmin">Kelola data guru dengan menambah, mengedit, dan menghapus guru.</h6>
        </div>
        <div class="d-flex align-items-center">
            <button type="button" type="button" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#addTeacherModal">Tambah Guru</button>
        </div>
    </div>

    @livewire('teacher-list')
@endsection
