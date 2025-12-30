<div>
    <x-modal id="addStudentModal" title="Tambah Siswa Baru" action="store">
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
            <label class="form-label small fw-bold" for="date_of_birth">Tanggal Lahir</label>
            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                wire:model.defer="date_of_birth">
            @error('date_of_birth')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold" for="place_of_birth">Tempat Lahir</label>
            <input type="text" class="form-control @error('place_of_birth') is-invalid @enderror"
                wire:model.defer="place_of_birth">
            @error('place_of_birth')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label class="form-label small fw-bold" for="nisn">NISN</label>
            <input type="text" class="form-control @error('nisn') is-invalid @enderror" wire:model.defer="nisn">
            @error('nisn')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">

            <label class="form-label small fw-bold" for="gender">Jenis Kelamin</label>

            <select class="form-select @error('gender') is-invalid @enderror" wire:model.defer="gender">
                <option value="">Pilih Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>



        <div class="mb-3">
            <label class="form-label small fw-bold" for="class_id">Kelas</label>

            <select class="form-select @error('class_id') is-invalid @enderror" wire:model.defer="class_id">
                <option value="">Pilih Kelas</option>
                @foreach ($listClasses as $classData)
                    <option value="{{ $classData->id }}">{{ $classData->class_name }}</option>
                @endforeach
            </select>
            @error('class_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </x-modal>

    @if ($classes->isEmpty())
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body text-center p-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="empty" style="width: 80px;"
                    class="opacity-25 mb-3">
                <p class="text-muted fw-light">Belum ada data siswa yang tersedia untuk ditampilkan.</p>
            </div>
        </div>
    @else
        @php
            $headers = ['Nama Lengkap', 'NISN', 'Detail'];
            $colWidths = ['45%', '20%', '15%'];
            $classes = $classes;
            $dataFor = 'siswa';
        @endphp
        <x-grouped-data-table :headers="$headers" :classes="$classes" :dataFor="$dataFor" :colWidths="$colWidths" />


        <x-detail-and-edit-modal id="classDetailModal" :isEdit="$isEdit">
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
                <label class="form-label small fw-bold" for="date_of_birth">Tanggal Lahir</label>
                <input type="date" {{ $isEdit ? '' : 'disabled' }}
                    class="form-control @error('date_of_birth') is-invalid @enderror" wire:model.defer="date_of_birth">

                @error('date_of_birth')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold" for="place_of_birth">Tempat Lahir</label>
                <input type="text" {{ $isEdit ? '' : 'disabled' }}
                    class="form-control @error('place_of_birth') is-invalid @enderror"
                    wire:model.defer="place_of_birth">

                @error('place_of_birth')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold" for="nisn">NISN</label>
                <input type="text" {{ $isEdit ? '' : 'disabled' }}
                    class="form-control @error('nisn') is-invalid @enderror" wire:model.defer="nisn">

                @error('nisn')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold" for="gender">Jenis Kelamin</label>
                <select {{ $isEdit ? '' : 'disabled' }} class="form-select @error('gender') is-invalid @enderror"
                    wire:model.defer="gender">
                    <option value="" disabled>Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

                @error('gender')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold" for="class_id">Kelas</label>
                <select {{ $isEdit ? '' : 'disabled' }} class="form-select @error('class_id') is-invalid @enderror"
                    wire:model.defer="class_id">
                    <option value="" disabled>Pilih Kelas</option>
                    @foreach ($listClasses as $c)
                        <option value="{{ $c->id }}">{{ $c->class_name }}</option>
                    @endforeach
                </select>

                @error('class_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </x-detail-and-edit-modal>
    @endif
</div>
