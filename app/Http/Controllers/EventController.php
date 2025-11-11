<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Method untuk menampilkan daftar semua event aktif
    public function index()
    {
        // 1. Ambil event yang akan datang (Upcoming)
        // Diurutkan dari yang paling dekat tanggalnya
        $upcomingEvents = Event::where('is_active', true)
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->get();

        // 2. Ambil event yang sudah lampau (Past)
        // Diurutkan dari yang paling baru selesai
        $pastEvents = Event::where('is_active', true)
            ->where('start_date', '<', now())
            ->orderBy('start_date', 'desc')
            ->get(); // Anda bisa menambahkan ->take(6) jika hanya ingin menampilkan beberapa event terakhir

        // 3. Kirim kedua variabel ke view
        return view('event.index', [
            'upcomingEvents' => $upcomingEvents,
            'pastEvents' => $pastEvents,
        ]);
    }
    // Method untuk menampilkan satu event berdasarkan slug
    // app/Http/Controllers/EventController.php

    public function show(Event $event)
    {
        // Pastikan hanya event aktif yang bisa diakses
        if (!$event->is_active) {
            abort(404);
        }

        // --- LOGIKA BARU: BUAT PETA PERSONNEL UNTUK AKSES MUDAH DI VIEW ---
        $personnelMap = [];
        if (!empty($event->personnel)) {
            // Gabungkan speakers dan moderators ke dalam satu peta
            $allPersonnel = array_merge($event->personnel['speakers'] ?? [], $event->personnel['moderators'] ?? []);
            foreach ($allPersonnel as $person) {
                // Gunakan ID unik sebagai key
                $personnelMap[$person['id']] = $person;
            }
        }
        // --- SELESAI LOGIKA BARU ---

        return view('event.show', [
            'event' => $event,
            'personnelMap' => $personnelMap // Kirim peta ini ke view
        ]);
    }
}
