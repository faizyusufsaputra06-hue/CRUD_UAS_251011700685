@extends('layouts.app')
@section('title', 'Panel pengelola')
@section('body-class', 'admin-body')
@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
@endpush
@section('content')
    <section class="admin-shell">
        <div class="container-xl">
            <div class="admin-top">
                <div>
                    <div class="eyebrow dark-eyebrow">RUANG KENDALI <span>·</span> JADWAL MRT</div>
                    <h1>Panel pengelola</h1>
                    <p class="section-lead">Atur daftar perjalanan pada satu tempat.</p>
                </div>
                <div class="admin-profile"><img src="{{ asset('images/profile/faiz-yusuf-saputra.jpg') }}"
                        alt="Foto profil Faiz Yusuf Saputra">
                    <div><strong>Faiz Yusuf Saputra</strong><small>Administrator</small></div>
                </div>
            </div>
            <div class="admin-stats">
                <div class="stat-card"><small>TOTAL
                        JADWAL</small><strong>{{ $totalSchedules }}</strong><span>perjalanan
                        tersimpan</span></div>
                <div class="stat-card"><small>STASIUN
                        AWAL</small><strong>{{ $stationCount }}</strong><span>titik asal
                        terdaftar</span></div>
                <div class="stat-card stat-card-accent">
                    <small>AKSES</small><strong>ADMIN</strong><span>data terkelola dengan aman</span>
                </div>
            </div>
            <div class="table-panel">
                <div class="table-panel-head">
                    <div>
                        <h2>Daftar jadwal</h2>
                        <p>Kelola waktu dan pasangan stasiun.</p>
                    </div>
                    <div class="table-actions">
                        <form action="{{ route('admin.dashboard') }}" method="GET"
                            class="admin-search"><label class="visually-hidden" for="admin-search">Cari
                                jadwal</label><input id="admin-search" name="q" type="search"
                                value="{{ $search }}" placeholder="Cari jadwal"><button
                                type="submit">Cari</button></form><a
                            class="btn btn-outline-dark rounded-pill"
                            href="{{ route('admin.reports.pdf') }}">Unduh PDF <span>↓</span></a><a
                            class="btn btn-signal" href="{{ route('admin.schedules.create') }}">+ Tambah
                            jadwal</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="schedule-table" class="table align-middle admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>GAMBAR / KERETA</th>
                                <th>STASIUN AWAL</th>
                                <th>STASIUN TUJUAN</th>
                                <th>BERANGKAT</th>
                                <th>TIBA</th>
                                <th>TARIF</th>
                                <th class="text-end">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($schedules as $schedule)
                                <tr>
                                    <td><span
                                            class="id-badge">#{{ str_pad((string) $schedule->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        <div class="train-cell"><img src="{{ $schedule->image_url }}"
                                                alt="">
                                            <div><strong>{{ $schedule->train_name }}</strong><small>Ratangga
                                                    · MRT Jakarta</small></div>
                                        </div>
                                    </td>
                                    <td>{{ $schedule->origin_station }}</td>
                                    <td>{{ $schedule->destination_station }}</td>
                                    <td class="time-cell">
                                        {{ substr((string) $schedule->departure_time, 0, 5) }}</td>
                                    <td class="time-cell">
                                        {{ substr((string) $schedule->arrival_time, 0, 5) }}</td>
                                    <td><span class="fare-badge">{{ $schedule->formatted_fare }}</span>
                                    </td>
                                    <td>
                                        <div class="row-actions"><a
                                                href="{{ route('admin.schedules.edit', $schedule) }}"
                                                class="action-edit">Ubah</a>
                                            <form method="POST"
                                                action="{{ route('admin.schedules.destroy', $schedule) }}"
                                                data-confirm="Hapus jadwal {{ $schedule->train_name }}? Tindakan ini tidak dapat dibatalkan.">
                                                @csrf @method('DELETE')<button type="submit"
                                                    class="action-delete">Hapus</button></form>
                                        </div>
                                    </td>
                                </tr>
                            @empty<tr>
                                    <td colspan="8">
                                        <div class="empty-row"><strong>Belum ada jadwal
                                                tersimpan.</strong><br><a
                                                href="{{ route('admin.schedules.create') }}">Tambahkan
                                                jadwal pertama</a></div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="table-footer"><span>Menampilkan
                        {{ $schedules->firstItem() ?? 0 }}–{{ $schedules->lastItem() ?? 0 }} dari
                        {{ $schedules->total() }} jadwal</span>{{ $schedules->links() }}</div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const table = document.querySelector('#schedule-table');
            if (window.DataTable && table && !table.querySelector('tbody td[colspan]')) {
                new DataTable(table, {
                    paging: false,
                    info: false,
                    ordering: true,
                    order: [],
                    language: {
                        search: 'Cari di tabel:',
                        zeroRecords: 'Tidak ada data yang cocok',
                        emptyTable: 'Belum ada jadwal.'
                    },
                    columnDefs: [{
                        targets: 7,
                        orderable: false
                    }]
                });
            }
        });
    </script>
@endpush
