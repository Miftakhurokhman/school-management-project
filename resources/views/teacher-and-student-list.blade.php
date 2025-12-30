@extends('main-layout')

@section('title', 'Daftar Siswa dan Guru')

@section('content')
    <div class="mb-4">
        <h4 class="pageTitleAdmin mb-0 text-black">Daftar Siswa dan Guru</h4>
        <h6 class="d-none d-md-block m-0 descMenuAdmin">Kelola data siswa dan guru dengan memonitor.</h6>
    </div>

    @livewire('teacher-and-student-list')
@endsection
