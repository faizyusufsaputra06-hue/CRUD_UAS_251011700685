@extends('layouts.app')
@section('title', $pageTitle)
@section('body-class', 'admin-body')

@section('content')
    <section class="admin-shell">
        <div class="container-xl">
            <a class="back-link" href="{{ route('admin.dashboard') }}">← Kembali ke daftar</a>

            <div class="form-page-heading">
                <div class="eyebrow dark-eyebrow">RUANG KENDALI <span>·</span> JADWAL MRT</div>
                <h1>{{ $pageTitle }}</h1>
                <p class="section-lead">Lengkapi detail perjalanan. Kolom bertanda * wajib diisi.</p>
            </div>

            <form class="schedule-form-panel" method="POST" enctype="multipart/form-data"
                data-fares='@json($fares)'
                action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}">
                @csrf
                @if ($schedule->exists)
                    @method('PUT')
                @endif

                @php
                    $hasCustomUpload =
                        $schedule->exists &&
                        str_starts_with((string) $schedule->image_path, 'uploads/');
                    $selectedImage = old('image_path', $schedule->image_path ?: 'bundaran-hi.jpg');
                    $previewSrc =
                        str_starts_with((string) $selectedImage, 'uploads/') && $schedule->exists
                            ? $schedule->image_url
                            : asset(
                                'images/stations/' .
                                    (array_key_exists($selectedImage, $stations)
                                        ? $selectedImage
                                        : 'bundaran-hi.jpg'),
                            );
                @endphp

                <div class="row g-4">
                    {{-- Kolom kiri: detail perjalanan --}}
                    <div class="col-lg-7">
                        <div class="form-section-label">01 <span>DETAIL PERJALANAN</span></div>

                        <div class="mb-3">
                            <label class="form-label" for="train_name">Nama Kereta *</label>
                            <input class="form-control @error('train_name') is-invalid @enderror"
                                id="train_name" name="train_name"
                                value="{{ old('train_name', $schedule->train_name) }}"
                                placeholder="Contoh: Ratangga 01" maxlength="100" required>
                            @error('train_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="origin_station">Stasiun Awal *</label>
                                <select
                                    class="form-select @error('origin_station') is-invalid @enderror"
                                    id="origin_station" name="origin_station" required>
                                    <option value="">Pilih stasiun</option>
                                    @foreach ($stations as $station)
                                        <option value="{{ $station }}"
                                            @selected(old('origin_station', $schedule->origin_station) === $station)>
                                            {{ $station }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('origin_station')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="destination_station">Stasiun Tujuan
                                    *</label>
                                <select
                                    class="form-select @error('destination_station') is-invalid @enderror"
                                    id="destination_station" name="destination_station" required>
                                    <option value="">Pilih stasiun</option>
                                    @foreach ($stations as $station)
                                        <option value="{{ $station }}"
                                            @selected(old('destination_station', $schedule->destination_station) === $station)>
                                            {{ $station }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('destination_station')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="departure_time">Waktu Keberangkatan
                                    *</label>
                                <input
                                    class="form-control @error('departure_time') is-invalid @enderror"
                                    id="departure_time" name="departure_time" type="time"
                                    value="{{ old('departure_time', $schedule->exists ? substr((string) $schedule->departure_time, 0, 5) : '') }}"
                                    required>
                                @error('departure_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="arrival_time">Waktu Kedatangan *</label>
                                <input class="form-control @error('arrival_time') is-invalid @enderror"
                                    id="arrival_time" name="arrival_time" type="time"
                                    value="{{ old('arrival_time', $schedule->exists ? substr((string) $schedule->arrival_time, 0, 5) : '') }}"
                                    required>
                                @error('arrival_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="fare">
                                Tarif Perjalanan (Rp)
                                <span class="text-muted fw-normal">(otomatis sesuai tarif resmi MRT,
                                    dapat disesuaikan)</span>
                            </label>
                            <input class="form-control @error('fare') is-invalid @enderror"
                                id="fare" name="fare" type="number" min="500"
                                max="100000" step="500"
                                value="{{ old('fare', $schedule->exists ? $schedule->effective_fare : '') }}"
                                placeholder="Terisi otomatis setelah memilih stasiun asal & tujuan">
                            @error('fare')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-hint mt-1" id="fare-helper">
                                Kosongkan untuk mengisi otomatis tarif normal resmi MRT Jakarta
                                (Rp3.000–Rp14.000).
                            </div>
                        </div>
                    </div>

                    {{-- Kolom kanan: gambar --}}
                    <div class="col-lg-5">
                        <div class="form-section-label">02 <span>GAMBAR PERJALANAN</span></div>

                        <div class="image-preview-frame">
                            <img id="schedule-image-preview" src="{{ $previewSrc }}"
                                alt="Pratinjau gambar jadwal">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="image_path">Pilih foto stasiun *</label>
                            <select class="form-select @error('image_path') is-invalid @enderror"
                                id="image_path" name="image_path" required>
                                @if ($hasCustomUpload)
                                    <option value="{{ $schedule->image_path }}"
                                        data-src="{{ $schedule->image_url }}"
                                        @selected($selectedImage === $schedule->image_path)>
                                        Gambar unggahan saat ini
                                    </option>
                                @endif
                                @foreach ($stations as $file => $station)
                                    <option value="{{ $file }}"
                                        data-src="{{ asset('images/stations/' . $file) }}"
                                        @selected($selectedImage === $file)>
                                        {{ $station }}
                                    </option>
                                @endforeach
                            </select>
                            @error('image_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="image_upload">
                                Atau unggah gambar sendiri
                                <span class="text-muted fw-normal">(opsional, maks. 4 MB)</span>
                            </label>
                            <input class="form-control @error('image_upload') is-invalid @enderror"
                                id="image_upload" name="image_upload" type="file"
                                accept="image/jpeg,image/png,image/webp">
                            @error('image_upload')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-hint">
                            JPG, PNG, atau WebP. Aset foto stasiun dari ZIP sudah tersedia sebagai
                            pilihan.
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a class="btn btn-outline-dark rounded-pill px-4"
                        href="{{ route('admin.dashboard') }}">Batal</a>
                    <button class="btn btn-signal" type="submit">
                        {{ $schedule->exists ? 'Simpan perubahan' : 'Simpan jadwal' }} <span>→</span>
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
