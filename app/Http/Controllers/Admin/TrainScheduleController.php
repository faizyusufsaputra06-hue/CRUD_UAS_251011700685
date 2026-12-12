<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $schedules = TrainSchedule::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('train_name', 'like', "%{$search}%")
                        ->orWhere('origin_station', 'like', "%{$search}%")
                        ->orWhere('destination_station', 'like', "%{$search}%");
                });
            })
            ->orderBy('departure_time')
            ->paginate(10)
            ->withQueryString();

        $totalSchedules = TrainSchedule::count();
        $stationCount = TrainSchedule::query()->distinct('origin_station')->count('origin_station');

        return view('admin.schedules.index', compact('schedules', 'search', 'totalSchedules', 'stationCount'));
    }

    public function create(): View
    {
        return view('admin.schedules.form', [
            'schedule' => new TrainSchedule(),
            'stations' => config('stations'),
            'fares' => config('fares'),
            'pageTitle' => 'Tambah jadwal',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['image_path'] = $request->file('image_upload')
            ? $request->file('image_upload')->store('uploads/schedules', 'public')
            : $data['image_path'];
        $data['fare'] ??= TrainSchedule::lookupOfficialFare($data['origin_station'], $data['destination_station']);
        if (! Schema::hasColumn('train_schedules', 'fare')) {
            unset($data['fare']);
        }
        unset($data['image_upload']);

        TrainSchedule::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'Jadwal kereta berhasil ditambahkan.');
    }

    public function edit(TrainSchedule $trainSchedule): View
    {
        return view('admin.schedules.form', [
            'schedule' => $trainSchedule,
            'stations' => config('stations'),
            'fares' => config('fares'),
            'pageTitle' => 'Ubah jadwal',
        ]);
    }

    public function update(Request $request, TrainSchedule $trainSchedule): RedirectResponse
    {
        $data = $this->validatedData($request, $trainSchedule);
        $oldImage = $trainSchedule->image_path;

        if ($request->file('image_upload')) {
            $data['image_path'] = $request->file('image_upload')->store('uploads/schedules', 'public');
            $this->deleteUploadedImage($oldImage);
        } elseif ($data['image_path'] !== $oldImage) {
            $this->deleteUploadedImage($oldImage);
        }

        $data['fare'] ??= TrainSchedule::lookupOfficialFare($data['origin_station'], $data['destination_station']);
        if (! Schema::hasColumn('train_schedules', 'fare')) {
            unset($data['fare']);
        }
        unset($data['image_upload']);
        $trainSchedule->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Jadwal kereta berhasil diperbarui.');
    }

    public function destroy(TrainSchedule $trainSchedule): RedirectResponse
    {
        $this->deleteUploadedImage($trainSchedule->image_path);
        $trainSchedule->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Jadwal kereta berhasil dihapus.');
    }

    private function validatedData(Request $request, ?TrainSchedule $trainSchedule = null): array
    {
        $allowedImages = array_keys(config('stations'));
        if ($trainSchedule !== null && str_starts_with((string) $trainSchedule->image_path, 'uploads/schedules/')) {
            $allowedImages[] = $trainSchedule->image_path;
        }

        return $request->validate([
            'train_name' => ['required', 'string', 'max:100'],
            'origin_station' => ['required', 'string', 'max:120', 'different:destination_station'],
            'destination_station' => ['required', 'string', 'max:120'],
            'departure_time' => ['required', 'date_format:H:i'],
            'arrival_time' => ['required', 'date_format:H:i', 'after:departure_time'],
            'fare' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'image_path' => ['required', Rule::in($allowedImages)],
            'image_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'train_name.required' => 'Nama kereta wajib diisi.',
            'origin_station.different' => 'Stasiun awal dan tujuan harus berbeda.',
            'arrival_time.after' => 'Waktu kedatangan harus sesudah waktu keberangkatan.',
            'fare.integer' => 'Tarif harus berupa angka bulat (Rupiah).',
            'fare.min' => 'Tarif minimal Rp1.',
            'fare.max' => 'Tarif maksimal Rp100.000.',
            'image_path.required' => 'Pilih gambar stasiun atau unggah gambar jadwal.',
            'image_upload.image' => 'File harus berupa gambar.',
            'image_upload.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);
    }

    private function deleteUploadedImage(string $path): void
    {
        if (str_starts_with($path, 'uploads/schedules/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
