@extends('layouts.app')
@section('title', 'Detail jadwal')
@section('content')
    <section class="detail-section">
        <div class="container-xl"><a class="back-link" href="{{ route('home') }}#jadwal">← Kembali ke
                jadwal</a>
            <div class="detail-panel">
                <div class="detail-photo"><img src="{{ $trainSchedule->image_url }}"
                        alt="Foto rute {{ $trainSchedule->origin_station }}"></div>
                <div class="detail-info">
                    <div class="eyebrow dark-eyebrow">DETAIL PERJALANAN <span>·</span>
                        {{ $trainSchedule->train_name }}</div>
                    <h1>{{ $trainSchedule->origin_station }}<span
                            class="detail-arrow">→</span>{{ $trainSchedule->destination_station }}</h1>
                    <p class="section-lead">Informasi jadwal dan tarif perjalanan MRT Jakarta.</p>
                    <div class="detail-time-row">
                        <div><small>WAKTU
                                KEBERANGKATAN</small><strong>{{ substr((string) $trainSchedule->departure_time, 0, 5) }}</strong>
                        </div>
                        <div><small>WAKTU
                                KEDATANGAN</small><strong>{{ substr((string) $trainSchedule->arrival_time, 0, 5) }}</strong>
                        </div>
                        <div><small>TARIF TIKET</small><strong
                                class="detail-fare">{{ $trainSchedule->formatted_fare }}</strong></div>
                    </div>
                    <div class="detail-notice">Jadwal bersifat simulasi akademik; tarif mengacu pada
                        tarif normal resmi MRT Jakarta (Rp3.000–Rp14.000).</div>
                </div>
            </div>
        </div>
    </section>
@endsection
