@props(['id', 'isEdit'])

<div
    wire:ignore.self
    class="modal fade"
    id="{{ $id }}"
    tabindex="-1"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-sm">

            {{-- HEADER --}}
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    {{ $isEdit ? 'Edit Kelas' : 'Detail Kelas' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body">
                {{ $slot }}
            </div>

            {{-- FOOTER --}}
            <div class="modal-footer d-flex justify-content-between">

                @if (!$isEdit)
                    <div>
                        <button type="button" class="btn btn-warning" wire:click="enableEdit">
                            Edit
                        </button>

                        <button type="button" class="btn btn-danger" wire:click="delete">
                            Hapus
                        </button>
                    </div>
                @endif

                @if ($isEdit)
                    <div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="button" class="btn btn-primary" wire:click="update">
                            Simpan
                        </button>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
