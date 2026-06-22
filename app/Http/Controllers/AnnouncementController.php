<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'announcements' => Announcement::with('creator')->latest('published_at')->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $this->normalizeBoolean($data, 'is_active');
        $data['created_by'] = $request->user()->id;

        $announcement = Announcement::create($data);

        if ($announcement->is_active === 'true' || $announcement->is_active === true) {
            $audience = $announcement->audience ?? 'all';
            $users = collect();
            if ($audience === 'all') {
                $users = \App\Models\User::all();
            } else {
                $roleMap = ['employee' => 'pegawai', 'hrd' => 'hrd', 'finance' => 'keuangan'];
                if (isset($roleMap[$audience])) {
                    $users = \App\Models\User::role($roleMap[$audience])->get();
                }
            }

            $notifications = [];
            $now = now();
            foreach ($users as $u) {
                if ($u->id !== $request->user()->id) {
                    $notifications[] = [
                        'user_id' => $u->id,
                        'title' => 'Pengumuman Baru',
                        'message' => $announcement->title,
                        'type' => 'announcement',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
            if (!empty($notifications)) {
                \App\Models\Notification::insert($notifications);
            }
        }

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.announcements.page')->with('success', 'Pengumuman dibuat.');
        }

        return response()->json(['announcement' => $announcement], 201);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $request->validate($this->rules());
        $this->normalizeBoolean($data, 'is_active');

        $announcement->update($data);

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.announcements.page')->with('success', 'Pengumuman diperbarui.');
        }

        return response()->json(['announcement' => $announcement]);
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->update(['is_active' => 'false']);

        if (! request()->expectsJson()) {
            return redirect()->route('hrd.announcements.page')->with('success', 'Pengumuman dinonaktifkan.');
        }

        return response()->json(['message' => 'Pengumuman dinonaktifkan.']);
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'audience' => ['nullable', 'in:all,employee,hrd,finance'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:published_at'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    private function normalizeBoolean(array &$data, string $key): void
    {
        if (array_key_exists($key, $data)) {
            $data[$key] = filter_var($data[$key], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
        }
    }
}
