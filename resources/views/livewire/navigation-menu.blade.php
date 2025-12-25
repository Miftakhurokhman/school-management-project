<div id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom">Admin Sekolah</div>
    <div class="list-group list-group-flush">
        <a href="/daftar-kelas" wire:navigate class="fw-semibold list-group-item list-group-item-action">Daftar Kelas</a>
        <a href="/daftar-siswa" wire:navigate class="fw-semibold list-group-item list-group-item-action">Daftar Siswa</a>
        <a href="/daftar-guru" wire:navigate class="fw-semibold list-group-item list-group-item-action">Daftar Guru</a>

        <form action="" method="POST" class="mt-5 p-3">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Logout</button>
        </form>
    </div>
</div>
