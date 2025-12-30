@extends('main-layout')

@section('title', 'Daftar Siswa')

@section('content')
    <div class="d-flex justify-content-between mb-4">
        <div>
            <h4 class="pageTitleAdmin mb-0 text-black">Daftar Siswa</h4>
            <h6 class="d-none d-md-block m-0 descMenuAdmin">Kelola data siswa dengan menambah, mengedit, dan menghapus siswa.</h6>
        </div>
        <div class="d-flex align-items-center">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#addStudentModal">Tambah Siswa</button>
        </div>
    </div>

    @livewire('student-list')
@endsection
