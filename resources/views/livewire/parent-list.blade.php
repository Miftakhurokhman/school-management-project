<div>
    <x-modal id="addClassModal" title="Tambah Orang Tua Siswa" action="store">
        <div class="mb-3">
            <label class="form-label small fw-bold" for="first_name">Nama Depan</label>
            <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                wire:model.defer="first_name">
            @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold" for="last_name">Nama Belakang</label>
            <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                wire:model.defer="last_name">
            @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold" for="student_id">Siswa</label>

            <select class="form-select @error('student_id') is-invalid @enderror" wire:model.defer="student_id">
                <option value="">Pilih Siswa</option>
                @foreach ($listStudents as $studentData)
                    <option value="{{ $studentData->id }}">{{ $studentData->first_name }} {{ $studentData->last_name }}</option>
                @endforeach
            </select>
            @error('student_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>        
    </x-modal>
    <div class="card shadow-sm border-0 rounded-3">
        @if ($parents->isEmpty())
            <div class="card-body text-center p-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="empty" style="width: 80px;"
                    class="opacity-25 mb-3">
                <p class="text-muted fw-light">Belum ada data orang tua yang tersedia untuk ditampilkan.</p>
            </div>
        @else
            <div class="card shadow-sm border-0 rounded-3">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-secondary">
                                <th class="ps-4 py-3 text-uppercase small fw-bold"
                                    style="letter-spacing: 1px; width: 5%">No</th>
                                <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px; width: 65%">
                                    Nama Orang Tua</th>
                                <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px; width: 15%">
                                    Tindakan</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($parents as $parentIndex => $parent)
                                <tr class="border-transparent" style="width: 20%">

                                    <td class="py-3 ps-4">
                                        <div class="fw-semibold text-dark">
                                            {{ $parents->firstItem() + $parentIndex }}
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="fw-semibold text-dark">{{ $parent->first_name }} {{ $parent->last_name }}</div>
                                    </td>
                                    <td class="py-3">
                                        <button type="button" wire:click="openDetail({{ $parent->id }})"
                                            class="btn rounded-circle btn-outline-info p-2">
                                            <div class="d-flex justify-content-center align-items-center"
                                                style="width: 20px; height:20px">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-info-lg" viewBox="0 0 16 16">
                                                    <path
                                                        d="m9.708 6.075-3.024.379-.108.502.595.108c.387.093.464.232.38.619l-.975 4.577c-.255 1.183.14 1.74 1.067 1.74.72 0 1.554-.332 1.933-.789l.116-.549c-.263.232-.65.325-.905.325-.363 0-.494-.255-.402-.704zm.091-2.755a1.32 1.32 0 1 1-2.64 0 1.32 1.32 0 0 1 2.64 0" />
                                                </svg>
                                            </div>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <x-detail-and-edit-modal id="parentDetailModal" :isEdit="$isEdit">
                <div class="mb-3">
                    <label class="form-label small fw-bold" for="first_name">Nama Depan</label>
                    <input type="text" {{ $isEdit ? '' : 'disabled' }}
                        class="form-control @error('first_name') is-invalid @enderror" wire:model.defer="first_name">

                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold" for="last_name">Nama Belakang</label>
                    <input type="text" {{ $isEdit ? '' : 'disabled' }}
                        class="form-control @error('last_name') is-invalid @enderror" wire:model.defer="last_name">

                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                <label class="form-label small fw-bold" for="student_id">Siswa</label>
                <select {{ $isEdit ? '' : 'disabled' }} class="form-select @error('student_id') is-invalid @enderror"
                    wire:model.defer="student_id">
                    <option value="" disabled>Pilih siswa</option>
                    @foreach ($listStudents as $c)
                        <option value="{{ $c->id }}">{{ $c->first_name }} {{ $c->last_name }}</option>
                    @endforeach
                </select>

                @error('student_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            </x-detail-and-edit-modal>
        @endif
    </div>
    @if (!$parents->isEmpty())
        <div class="card-footer bg-white border-top p-3">
            <div class="d-flex justify-content-end">
                {{ $parents->links('vendor.pagination.custom-bootstrap') }}
            </div>
        </div>
    @endif
</div>
