@extends('main-layout')

@section('content')
    <div class="mb-4">
        <h4 class="pageTitleAdmin mb-0 text-black">Daftar Kelas</h4>
        <h6 class="d-none d-md-block m-0 descMenuAdmin">Kelola data kelas dengan menambah, mengedit, dan menghapus kelas.</h6>
    </div>

    @livewire('class-list')
@endsection
