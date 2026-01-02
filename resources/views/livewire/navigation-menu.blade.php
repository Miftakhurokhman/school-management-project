<div id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4">
        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-2" style="width: 45px; height: 45px;">
            <i class="bi bi-mortarboard-fill fs-4"></i>
        </div>
        <h6 class="fw-bold text-dark mb-0">SIAKAD</h6>
    </div>

    <div class="list-group list-group-flush">
        <div class="section-title">Menu Utama</div>
        
        <a href="/daftar-kelas" wire:navigate 
           class="list-group-item list-group-item-action {{ request()->is('daftar-kelas') ? 'active' : '' }}">
            <i class="bi bi-door-open me-2"></i> Daftar Kelas
        </a>

        <a href="/daftar-siswa" wire:navigate 
           class="list-group-item list-group-item-action {{ request()->is('daftar-siswa') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i> Daftar Siswa
        </a>

        <a href="/daftar-guru" wire:navigate 
           class="list-group-item list-group-item-action {{ request()->is('daftar-guru') ? 'active' : '' }}">
            <i class="bi bi-person-badge me-2"></i> Daftar Guru
        </a>

        
        <a href="/daftar-siswa-dan-guru" wire:navigate 
           class="list-group-item list-group-item-action {{ request()->is('daftar-siswa-dan-guru') ? 'active' : '' }}">
            <i class="bi bi-person-vcard me-2"></i> Daftar Siswa dan Guru
        </a>

        
        <a href="/daftar-orang-tua" wire:navigate 
           class="list-group-item list-group-item-action {{ request()->is('daftar-orang-tua') ? 'active' : '' }}">
            <i class="bi bi-person-vcard me-2"></i> Daftar Orang Tua
        </a>

        <div class="mt-4 px-3">
            <button wire:click="logout" class="btn btn-outline-danger w-100 rounded-3 py-2 fw-semibold">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </div>
    </div>
</div>