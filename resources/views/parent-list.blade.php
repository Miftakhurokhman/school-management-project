@extends('main-layout')

@section('title', 'Daftar Orang Tua')

@section('content')
    <div class="d-flex justify-content-between mb-4">
        <div>
            <h4 class="pageTitleAdmin mb-0 text-black">Daftar Orang Tua</h4>
            <h6 class="d-none d-md-block m-0 descMenuAdmin">Kelola data orang tua dengan menambah, mengedit, dan menghapus orang tua.
            </h6>
        </div>
        <div class="d-flex align-items-center">
            <button type="button" type="button" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#addClassModal">Tambah Orang Tua</button>
        </div>
    </div>

    @livewire('parent-list')
@endsection
