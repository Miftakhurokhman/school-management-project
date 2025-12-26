@props(['id', 'title', 'action'])
<div wire:ignore.self class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollabl">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold text-dark">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form wire:submit.prevent="{{ $action }}">
                <div class="modal-body">
                    {{ $slot }}
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light small" data-bs-toggle="modal" data-bs-target="#{{ $id }}">Batal</button>
                    <button type="submit" class="btn btn-secondary px-4">
                        <span wire:loading wire:target="{{ $action }}" class="spinner-border spinner-border-sm me-1"></span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>