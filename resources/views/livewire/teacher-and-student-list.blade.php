<div class="card shadow-sm border-0 rounded-3">
    @if ($classes->isEmpty())
        <div class="card-body text-center p-5">
            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="empty" style="width: 80px;"
                class="opacity-25 mb-3">
            <p class="text-muted fw-light">Belum ada data yang tersedia untuk ditampilkan.</p>
        </div>
    @else
        <div class="table-responsive" style="max-height: 500px; overflow-y: auto; scrollbar-width: thin;">
            <table class="table align-middle mb-0"
                style="table-layout: fixed; width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead class="bg-light" style="position: sticky; top: 0; z-index: 40;">
                    <tr class="text-secondary">
                        <th class="ps-4 py-3 text-uppercase small fw-bold"
                            style="width: 25%; position: sticky; left: 0; z-index: 50;">
                            Nama Kelas
                        </th>
                        <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px;">
                            Daftar Anggota Kelas
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($classes as $class)
                        @php
                            $teachers = $class->teachers;
                            $students = $class->students;

                            $totalRows = 2;
                            $totalRows += $teachers->count() > 0 ? $teachers->count() : 1;
                            $totalRows += $students->count() > 0 ? $students->count() : 1;
                        @endphp

                        <tr>
                            <td rowspan="{{ $totalRows }}" class="ps-4 align-top border-end"
                                style="position: sticky; left: 0; z-index: 10; background: #fff; vertical-align: top;">
                                <div style="position: sticky; top: 60px; padding-top: 10px; padding-bottom: 10px;">
                                    <div class="fw-bold text-dark mb-0">{{ $class->class_name }}</div>
                                    <small class="text-muted" style="font-size: 0.7rem;">
                                        {{ $teachers->count() }} Guru & {{ $students->count() }} Siswa
                                    </small>
                                </div>
                            </td>

                            <td class="py-2 ps-3 bg-primary"
                                style="position: sticky; top: 53.74px; z-index: 30; border-bottom: 1px solid #eee; border-top: 1px solid #eee;">
                                <div class="fw-bold text-white" style="font-size: 0.75rem;">
                                    DAFTAR GURU
                                </div>
                            </td>
                        </tr>

                        @forelse ($teachers as $teacher)
                            <tr>
                                <td class="py-3 ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-soft-ui me-3 text-uppercase fw-bold text-secondary bg-light rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px; font-size: 0.8rem; border: 1px solid #eee;">
                                            {{ substr($teacher->first_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark small">{{ $teacher->first_name }}
                                                {{ $teacher->last_name }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">NIP: {{ $teacher->nip }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-2 ps-3 text-muted small italic">Tidak ada data guru.</td>
                            </tr>
                        @endforelse

                        <tr>
                            <td class="py-2 ps-3 bg-primary"
                                style="position: sticky; top: 53.74px; z-index: 30; border-bottom: 1px solid #eee; border-top: 1px solid #eee;">
                                <div class="fw-bold text-white" style="font-size: 0.75rem;">
                                    DAFTAR SISWA
                                </div>
                            </td>
                        </tr>

                        @forelse ($students as $student)
                            <tr>
                                <td class="py-3 ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-soft-ui me-3 text-uppercase fw-bold text-success bg-light rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px; font-size: 0.8rem; border: 1px solid #eee;">
                                            {{ substr($student->first_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark small">{{ $student->first_name }}
                                                {{ $student->last_name }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">NISN:
                                                {{ $student->nisn }}</div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-2 ps-3 text-muted small italic">Tidak ada data siswa.</td>
                            </tr>
                        @endforelse

                        <tr style="height: 15px; background-color: #f8f9fa;">
                            <td colspan="1"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($classes->hasPages())
        <div class="card-footer bg-white border-top p-3">
            <div class="d-flex justify-content-end">
                {{ $classes->links('vendor.pagination.custom-bootstrap') }}
            </div>
        </div>
    @endif
</div>
