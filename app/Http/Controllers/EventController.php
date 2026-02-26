<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::where('is_active', true);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            switch($request->status) {
                case 'akan_datang':
                    $query->where('tanggal_mulai', '>', now());
                    break;
                case 'berlangsung':
                    $query->where('tanggal_mulai', '<=', now())
                           ->where('tanggal_selesai', '>=', now());
                    break;
                case 'selesai':
                    $query->where('tanggal_selesai', '<', now());
                    break;
            }
        }

        $events = $query->orderBy('tanggal_mulai')->paginate(9);

        // Hitung jumlah per status
        $counts = [
            'akan_datang' => Event::where('is_active', true)
                ->where('tanggal_mulai', '>', now())->count(),
            'berlangsung' => Event::where('is_active', true)
                ->where('tanggal_mulai', '<=', now())
                ->where('tanggal_selesai', '>=', now())->count(),
            'selesai' => Event::where('is_active', true)
                ->where('tanggal_selesai', '<', now())->count(),
        ];

        return view('events.index', compact('events', 'counts'));
    }

    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $eventsLain = Event::where('is_active', true)
            ->where('id', '!=', $event->id)
            ->where('tanggal_mulai', '>', now())
            ->limit(3)
            ->get();

        return view('events.show', compact('event', 'eventsLain'));
    }
}
