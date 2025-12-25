<div>
    <div class="card shadow-sm border-0 rounded-3">
        @if ($classes->isEmpty())
            <div class="card-body text-center p-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="empty" style="width: 80px;"
                    class="opacity-25 mb-3">
                <p class="text-muted fw-light">Belum ada data siswa yang tersedia untuk ditampilkan.</p>
            </div>
        @else
            @php
                $headers = ['Nama Lengkap', 'NISN', 'Detail'];
                $colWidths = ['45%', '20%', '15%'];
                $classes = $classes;
                $dataFor = 'siswa';
            @endphp
            <x-grouped-data-table :headers="$headers" :classes="$classes" :dataFor="$dataFor" :colWidths="$colWidths" />
        @endif
    </div>

</div>
