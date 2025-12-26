<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4 p-md-5">
        <div class="mb-4">
            <h5 class="fw-bold text-dark">Masuk</h5>
            <p class="text-muted small">Gunakan akun admin Anda</p>
        </div>

        {{-- Pesan Error Umum --}}
            @if ($errors->has('email') || $errors->has('password'))
                <div class="alert alert-danger border-0 small py-2 fw-semibold" style="font-size: 0.8rem;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Email atau password yang Anda masukkan tidak sesuai.
                </div>
            @endif
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Alamat Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" class="form-control bg-light border-start-0 ps-0" wire:model.defer="email"
                    placeholder="admin@sekolah.id">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" class="form-control bg-light border-start-0 ps-0" placeholder="••••••••"
                    wire:model.defer="password">
            </div>
        </div>

        <button type="button" wire:click="login" class="btn btn-primary w-100 py-2 fw-bold shadow-sm rounded-3">
            <span wire:loading wire:target="login" class="spinner-border spinner-border-sm me-1"></span>
            Masuk Sekarang
        </button>

    </div>
</div>
