<div>
    <div class="card shadow-sm border-0 rounded-3">
        <div class="table-responsive" style="max-height: 500px; overflow-y: auto; scrollbar-width: thin;">
            <table class="table align-middle mb-0"
                style="table-layout: fixed; width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead class="bg-light" style="position: sticky; top: 0; z-index: 40;">
                    <tr class="text-secondary">
                        <th class="ps-4 py-3 text-uppercase small fw-bold"
                            style="width: 20%; position: sticky; left: 0; z-index: 50;">
                            Nama Kelas
                        </th>
                        <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px;">Nama
                            Lengkap</th>
                        @if ($dataFor == 'siswa')
                            <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px;">Orang Tua</th>
                        @endif
                        <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px;">
                            {{ $dataFor === 'guru' ? 'NIP' : 'NISN' }}</th>
                        <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px;width: 15%;">Tindakan
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($classes as $class)
                        @php
                            $items = $dataFor === 'guru' ? $class->teachers : $class->students;
                            $rowCount = $items->count();
                            $displayCount = $rowCount > 0 ? $rowCount : 1;
                        @endphp

                        @foreach ($items as $index => $item)
                            <tr>
                                @if ($index === 0)
                                    <td rowspan="{{ $displayCount }}" class="ps-4 align-top"
                                        style="position: sticky; left: 0; z-index: 10; vertical-align: top;">
                                        <div
                                            style="position: sticky; top: 60px; padding-top: 10px; padding-bottom: 10px;">
                                            <div class="fw-bold text-dark mb-0">{{ $class->class_name }}</div>
                                            <small class="text-muted" style="font-size: 0.7rem;">
                                                {{ $rowCount }} {{ ucfirst($dataFor) }}
                                            </small>
                                        </div>

                                    </td>
                                @endif

                                <td class="py-3 ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-soft-ui me-3 text-uppercase fw-bold text-secondary bg-light rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px; font-size: 0.8rem; border: 1px solid #eee;">
                                            {{ substr($item->first_name, 0, 1) }}
                                        </div>
                                        <div class="fw-semibold text-dark">{{ $item->first_name }}
                                            {{ $item->last_name }}</div>
                                    </div>
                                </td>
                                @if ($dataFor == 'siswa')
                                    <td class="py-3">
                                        <div class="fw-semibold text-dark">
                                            {{ $item->studentParent->first_name ?? '-' }}
                                            {{ $item->studentParent->first_name ?? '' }}</div>
                                    </td>
                                @endif
                                <td class="py-3">
                                    <div class="fw-semibold text-dark">
                                        {{ $dataFor === 'guru' ? $item->nip : $item->nisn }}</div>
                                </td>


                                <td class="py-3">
                                    <button type="button" wire:click="openDetail({{ $item->id }})"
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($classes->hasPages())
        <div class="card-footer bg-white border-top p-3">
            <div class="d-flex justify-content-end">
                {{ $classes->links('vendor.pagination.custom-bootstrap') }}
            </div>
        </div>
    @endif
</div>
