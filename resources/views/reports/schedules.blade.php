<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 34px 38px 42px
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #172d32;
            font-size: 10px
        }

        .head {
            border-bottom: 3px solid #08a88a;
            padding-bottom: 14px;
            margin-bottom: 18px
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #0d2b32
        }

        .brand span {
            color: #08a88a
        }

        .sub {
            color: #66777b;
            margin-top: 4px
        }

        .meta {
            font-size: 9px;
            color: #66777b;
            margin-top: 12px
        }

        .meta strong {
            color: #172d32
        }

        .note {
            background: #eff7f3;
            border-left: 3px solid #08a88a;
            padding: 8px 10px;
            margin: 0 0 14px;
            color: #49615f;
            font-size: 9px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th {
            background: #0d2b32;
            color: white;
            text-align: left;
            padding: 9px 8px;
            font-size: 8px;
            letter-spacing: .7px
        }

        td {
            padding: 9px 8px;
            border-bottom: 1px solid #e2e9e6;
            vertical-align: middle
        }

        tr:nth-child(even) td {
            background: #f7faf8
        }

        .id {
            color: #08a88a;
            font-weight: bold
        }

        .time {
            font-size: 12px;
            font-weight: bold
        }

        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            border-top: 1px solid #dce5e1;
            padding-top: 8px;
            color: #809092;
            font-size: 8px
        }
    </style>
</head>

<body>
    <div class="head">
        <div class="brand">JALUR<span>.</span> <small
                style="font-size:10px;letter-spacing:1px">LAPORAN JADWAL MRT</small></div>
        <div class="sub">Data jadwal kereta · Proyek Rekayasa Web UAS · Kelas 03SIFM003</div>
        <div class="meta"><strong>Mahasiswa:</strong> Faiz Yusuf Saputra &nbsp; | &nbsp;
            <strong>NIM:</strong> 251011700685 &nbsp; | &nbsp; <strong>Tanggal cetak:</strong>
            {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    <div class="note">Data dalam laporan ini merupakan data simulasi untuk kebutuhan akademik,
        bukan informasi operasional MRT Jakarta secara real-time.</div>
    <table>
        <thead>
            <tr>
                <th>ID JADWAL</th>
                <th>NAMA KERETA</th>
                <th>STASIUN AWAL</th>
                <th>STASIUN TUJUAN</th>
                <th>KEBERANGKATAN</th>
                <th>KEDATANGAN</th>
                <th>TARIF</th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedules as $schedule)
                <tr>
                    <td class="id">#{{ str_pad((string) $schedule->id, 3, '0', STR_PAD_LEFT) }}
                    </td>
                    <td>{{ $schedule->train_name }}</td>
                    <td>{{ $schedule->origin_station }}</td>
                    <td>{{ $schedule->destination_station }}</td>
                    <td class="time">{{ substr((string) $schedule->departure_time, 0, 5) }}</td>
                    <td class="time">{{ substr((string) $schedule->arrival_time, 0, 5) }}</td>
                    <td><strong>{{ $schedule->formatted_fare }}</strong></td>
            </tr>@empty<tr>
                    <td colspan="7">Belum ada jadwal di dalam database.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">JALUR · Laporan dibuat dari sistem jadwal kereta untuk tugas akademik. Faiz
        Yusuf Saputra — 251011700685.</div>
</body>

</html>
