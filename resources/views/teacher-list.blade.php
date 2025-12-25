@extends('main-layout')

@section('content')
    <div class="mb-4">
        <h4 class="pageTitleAdmin mb-0 text-black">Daftar Guru</h4>
        <h6 class="d-none d-md-block m-0 descMenuAdmin">Kelola data guru dengan menambah, mengedit, dan menghapus guru.</h6>
    </div>

    @livewire('teacher-list')
@endsection
