<div>
    <div class="card shadow-sm border-0 rounded-3">
        @if ($classes->isEmpty())
            <div class="card-body text-center p-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="empty" style="width: 80px;"
                    class="opacity-25 mb-3">
                <p class="text-muted fw-light">Belum ada data kelas yang tersedia untuk ditampilkan.</p>
            </div>
        @else
            <div class="card shadow-sm border-0 rounded-3">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-secondary">
                                <th class="ps-4 py-3 text-uppercase small fw-bold"
                                    style="width: 20%; letter-spacing: 1px; width: 20%">No</th>
                                <th class="py-3 text-uppercase small fw-bold"
                                    style="width: 20%; letter-spacing: 1px; width: 65%">Nama Kelas</th>
                                <th class="py-3 text-uppercase small fw-bold" style="letter-spacing: 1px; width: 15%">
                                    Tindakan</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($classes as $classIndex => $class)
                                <tr class="border-transparent" style="width: 20%">

                                    <td class="py-3 ps-4">
                                        <div class="fw-semibold text-dark">
                                            {{ $classIndex + 1 }}
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="fw-semibold text-dark">{{ $class->class_name }}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex justify-content-center align-items-center gap-1">
                                            <button type="button"
                                                onclick="event.stopPropagation(); deleteModal('. $c->id .')"
                                                data-bs-toggle="modal" data-bs-target="#secondConfirmModal"
                                                class="btn rounded-circle btn-outline-danger p-2">
                                                <div class="d-flex justify-content-center align-items-center"
                                                    style="width: 20px; height:20px">
                                                    <svg width="20" height="20" viewBox="0 0 21 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_2386_13188)">
                                                            <path d="M2.92863 5.20996H4.56435H17.6501" stroke="#7D7D7D"
                                                                stroke-width="1.63571" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                            <path
                                                                d="M7.01792 5.2099V3.57419C7.01792 3.14037 7.19025 2.72432 7.49701 2.41757C7.80376 2.11081 8.21981 1.93848 8.65363 1.93848H11.9251C12.3589 1.93848 12.7749 2.11081 13.0817 2.41757C13.3884 2.72432 13.5608 3.14037 13.5608 3.57419V5.2099M16.0143 5.2099V16.6599C16.0143 17.0937 15.842 17.5098 15.5353 17.8165C15.2285 18.1233 14.8124 18.2956 14.3786 18.2956H6.20006C5.76624 18.2956 5.35019 18.1233 5.04344 17.8165C4.73668 17.5098 4.56435 17.0937 4.56435 16.6599V5.2099H16.0143Z"
                                                                stroke="#7D7D7D" stroke-width="1.63571"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M8.65363 9.29932V14.2065" stroke="#7D7D7D"
                                                                stroke-width="1.63571" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                            <path d="M11.9251 9.29932V14.2065" stroke="#7D7D7D"
                                                                stroke-width="1.63571" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_2386_13188">
                                                                <rect width="19.6286" height="19.6286" fill="white"
                                                                    transform="translate(0.47506 0.303223)" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>

                                                </div>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
