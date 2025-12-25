@extends('main-layout')

@section('content')
    <div class="mb-4">
        <h4 class="pageTitleAdmin mb-0 text-black">Daftar Siswa</h4>
        <h6 class="d-none d-md-block m-0 descMenuAdmin">Kelola data siswa dengan menambah, mengedit, dan menghapus siswa.</h6>
    </div>

    @livewire('student-list')
@endsection
