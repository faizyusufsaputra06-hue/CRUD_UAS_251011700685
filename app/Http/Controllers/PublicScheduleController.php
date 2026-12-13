<?php

namespace App\Http\Controllers;

use App\Models\TrainSchedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicScheduleController extends Controller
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
            ->paginate(6)
            ->withQueryString()
            ->fragment('jadwal');

        $stations = array_values(config('stations'));
        $fares = config('fares');

        return view('public.home', compact('schedules', 'search', 'stations', 'fares'));
    }

    public function show(TrainSchedule $trainSchedule): View
    {
        return view('public.show', compact('trainSchedule'));
    }
}