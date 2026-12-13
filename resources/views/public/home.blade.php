@extends('layouts.app')
@section('title', 'Jadwal keberangkatan')
@section('content')
    <section class="hero-wrap">
        <div class="container-xl hero-grid">
            <div class="hero-copy">
                <div class="eyebrow"><span class="signal-dot"></span> JAKARTA · LINTASAN KOTA</div>
                <h1>Perjalanan yang<br><em>terhubung.</em></h1>
                <p class="hero-lead">Jelajahi jadwal perjalanan MRT dengan cara yang lebih mudah dibaca.
                    Temukan rute dan waktu keberangkatan dalam satu pandangan.</p>
                <div class="hero-actions">
                    <a class="btn btn-signal" href="#jadwal">Lihat jadwal <span
                            aria-hidden="true">↓</span></a>
                    <a class="btn btn-signal-outline" href="#tarif">Cek tarif</a>
                </div>
                <div class="hero-caption"><span class="caption-line"></span><span>Rute Bundaran HI —
                        Lebak Bulus</span></div>
            </div>
            <div class="hero-photo" role="img"
                aria-label="Kereta melintas di kawasan stasiun MRT Jakarta">
                <div class="hero-photo-label"><span class="live-chip">JALUR
                        UTAMA</span><strong>North–South Line</strong><small>Bundaran HI ↔ Lebak
                        Bulus</small></div>
                <div class="photo-index">01 / 13</div>
            </div>
        </div>
    </section>
    <section class="route-strip" aria-label="Rangkaian stasiun MRT">
        <div class="container-xl route-strip-inner">
            <div class="route-kicker"><span>JALUR</span><strong>NS</strong></div>
            <div class="station-line">
                @foreach (['Bundaran HI', 'Dukuh Atas', 'Setiabudi', 'Bendungan Hilir', 'Istora', 'Senayan', 'ASEAN', 'Blok M', 'Blok A', 'Haji Nawi', 'Cipete Raya', 'Fatmawati', 'Lebak Bulus'] as $station)
                    <span class="station-stop"><i></i>{{ $station }}</span>
                @endforeach
            </div>
        </div>
    </section>
    <section class="schedule-section" id="jadwal">
        <div class="container-xl">
            <div
                class="section-heading d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-4">
                <div>
                    <div class="eyebrow dark-eyebrow">PAPAN KEBERANGKATAN <span>·</span> DEMO</div>
                    <h2>Jadwal perjalanan</h2>
                    <p class="section-lead">Pilih tujuan Anda, lalu simpan waktu keberangkatan.</p>
                </div>
                <form action="{{ route('home') }}#jadwal" method="GET" class="schedule-search"><label
                        class="visually-hidden" for="schedule-search">Cari nama kereta atau
                        stasiun</label><input id="schedule-search" name="q"
                        value="{{ $search }}" type="search"
                        placeholder="Cari kereta atau stasiun"><button type="submit"
                        aria-label="Cari">⌕</button></form>
            </div>
            <div class="schedule-meta"><span><b>{{ $schedules->total() }}</b> perjalanan
                    terdaftar</span></div>
            <div class="schedule-grid">
                @forelse ($schedules as $schedule)
                    <article class="schedule-card">
                        <a class="schedule-image" href="{{ route('schedules.show', $schedule) }}"><img
                                src="{{ $schedule->image_url }}"
                                alt="Stasiun {{ $schedule->origin_station }}"><span
                                class="train-tag">{{ $schedule->train_name }}</span><span
                                class="image-arrow">↗</span></a>
                        <div class="schedule-card-body">
                            <div class="schedule-times">
                                <div>
                                    <small>BERANGKAT</small><strong>{{ substr((string) $schedule->departure_time, 0, 5) }}</strong>
                                </div>
                                <div class="duration-rail"><i></i><span></span><i></i></div>
                                <div class="text-end">
                                    <small>TIBA</small><strong>{{ substr((string) $schedule->arrival_time, 0, 5) }}</strong>
                                </div>
                            </div>
                            <div class="route-labels">
                                <span>{{ $schedule->origin_station }}</span><span>{{ $schedule->destination_station }}</span>
                            </div>
                            <div class="card-footer-meta"><span class="fare-pill">Tarif
                                    {{ $schedule->formatted_fare }}</span><a class="card-more"
                                    href="{{ route('schedules.show', $schedule) }}">Lihat rincian
                                    <span>→</span></a></div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state"><span class="empty-icon">↔</span>
                        <h3>Belum ada jadwal ditemukan</h3>
                        <p>Coba kata pencarian lain, atau kembali lagi nanti.</p><a
                            href="{{ route('home') }}">Hapus pencarian</a>
                    </div>
                @endforelse
            </div>
            <div class="pagination-wrap">{{ $schedules->links() }}</div>
        </div>
    </section>
    <section class="fare-section" id="tarif">
        <div class="container-xl">
            <div class="fare-panel" data-fares='@json($fares)'>
                <div class="fare-panel-copy">
                    <div class="eyebrow dark-eyebrow">TARIF RESMI <span>·</span> NORTH–SOUTH LINE</div>
                    <h2>Cek tarif antarstasiun</h2>
                    <p class="section-lead">Mengacu pada tarif normal resmi MRT Jakarta (Pergub DKI
                        Jakarta No. 34 Tahun 2019), berkisar Rp3.000 hingga Rp14.000 sesuai jarak
                        antarstasiun.</p>
                </div>
                <div class="fare-panel-controls">
                    <div class="row g-3 align-items-end">
                        <div class="col-sm-6">
                            <label class="form-label" for="fare-calc-origin">Stasiun Awal</label>
                            <select class="form-select" id="fare-calc-origin">
                                @foreach ($stations as $station)
                                    <option value="{{ $station }}" @selected($station === 'Bundaran HI')>
                                        {{ $station }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="fare-calc-destination">Stasiun Tujuan</label>
                            <select class="form-select" id="fare-calc-destination">
                                @foreach ($stations as $station)
                                    <option value="{{ $station }}" @selected($station === 'Lebak Bulus')>
                                        {{ $station }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="fare-result-box">
                                <small>TARIF</small>
                                <strong id="fare-calc-output">Rp14.000</strong>
                            </div>
                        </div>
                    </div>
                    <div class="fare-calc-note" id="fare-calc-note">Rute penuh 13 stasiun · Pembayaran
                        non-tunai (KUE, KMT, JakLingko, MyMRTJ).</div>
                </div>
            </div>
        </div>
    </section>
    <section class="about-section" id="tentang">
        <div class="container-xl about-grid">
            <div>
                <div class="eyebrow">RUTE YANG MENYATUKAN</div>
                <h2>Lebih dari sekadar<br>titik di peta.</h2>
            </div>
            <p>JALUR merangkum informasi jadwal dalam tampilan yang ringkas dan mudah dipindai. Gunakan
                daftar perjalanan untuk melihat stasiun asal, tujuan, waktu berangkat, serta waktu tiba.
            </p>
            <div class="about-image"><img src="{{ asset('images/stations/bundaran-hi.jpg') }}"
                    alt="Stasiun MRT Bundaran HI"><span>01 — BUNDARAN HI</span></div>
            <div class="about-stat"><strong>13</strong><span>stasiun<br>North–South Line</span>
                <div class="mini-line"></div><small>Jalur terintegrasi di jantung Jakarta</small>
            </div>
        </div>
    </section>
@endsection
