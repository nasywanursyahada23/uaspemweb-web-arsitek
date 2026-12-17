<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    private function ensureAdmin(): User
    {
        $user = User::findOrFail(Auth::id());

        if ($user->role !== 'admin') {
            abort(403, 'Akses khusus admin.');
        }

        return $user;
    }

    public function index()
    {
        $user = $this->ensureAdmin();

        $stats = [
            'total_users'    => User::count(),
            'total_members'  => User::where('role', 'member')->count(),
            'total_projects' => Project::count(),
            'total_articles' => Article::count(),
            'total_messages' => ContactMessage::count(),
        ];

        $users = User::latest()->get();

        $projectQuery = Project::latest();
        if (method_exists(Project::class, 'user')) {
            $projectQuery->with('user');
        }
        $projects = $projectQuery->get();

        $articleQuery = Article::latest();
        if (method_exists(Article::class, 'user')) {
            $articleQuery->with('user');
        }
        $articles = $articleQuery->get();

        $messages = ContactMessage::latest()->get();

        $months = collect(range(5, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);

            return [
                'key'   => $date->format('Y-m'),
                'label' => $date->translatedFormat('M Y'),
            ];
        });

        $countByMonth = function ($collection) {
            return collect($collection)
                ->filter(fn ($row) => !empty($row->created_at))
                ->groupBy(fn ($row) => Carbon::parse($row->created_at)->format('Y-m'))
                ->map->count();
        };

        $usersByMonth    = $countByMonth($users);
        $membersByMonth  = $countByMonth($users->where('role', 'member'));
        $projectsByMonth = $countByMonth($projects);
        $articlesByMonth = $countByMonth($articles);
        $messagesByMonth = $countByMonth($messages);

        $buildSeries = function ($monthList) use (
            $usersByMonth,
            $membersByMonth,
            $projectsByMonth,
            $articlesByMonth,
            $messagesByMonth
        ) {
            return $monthList->map(function ($m) use (
                $usersByMonth,
                $membersByMonth,
                $projectsByMonth,
                $articlesByMonth,
                $messagesByMonth
            ) {
                $key = $m['key'];

                return [
                    'label'    => $m['label'],
                    'users'    => (int) ($usersByMonth[$key] ?? 0),
                    'members'  => (int) ($membersByMonth[$key] ?? 0),
                    'projects' => (int) ($projectsByMonth[$key] ?? 0),
                    'articles' => (int) ($articlesByMonth[$key] ?? 0),
                    'messages' => (int) ($messagesByMonth[$key] ?? 0),
                ];
            })->values()->all();
        };

        $chartPeriods = [
            '6m' => $buildSeries($months),
            '3m' => $buildSeries($months->slice(-3)),
        ];

        $memberCollection = $users->where('role', 'member');
        $totalMembersCount = $memberCollection->count();

        $activeUserIdsFromProjects = collect($projects)
            ->pluck('user_id')
            ->filter()
            ->map(fn ($id) => (int) $id);

        $activeUserIdsFromArticles = collect($articles)
            ->pluck('user_id')
            ->filter()
            ->map(fn ($id) => (int) $id);

        $activeIds = $activeUserIdsFromProjects->merge($activeUserIdsFromArticles)->unique();

        $activeMembersCount = $memberCollection->filter(function ($member) use ($activeIds) {
            if (isset($member->is_active)) {
                return (bool) $member->is_active;
            }
            if (!empty($member->status)) {
                return in_array(strtolower((string) $member->status), ['active', 'aktif'], true);
            }

            return $activeIds->contains((int) $member->id);
        })->count();

        $inactiveMembersCount = max(0, $totalMembersCount - $activeMembersCount);
        $activeMemberRate = $totalMembersCount > 0
            ? (int) round(($activeMembersCount / $totalMembersCount) * 100)
            : 0;

        $activeMemberStats = [
            'total_members'    => $totalMembersCount,
            'active_members'   => $activeMembersCount,
            'inactive_members' => $inactiveMembersCount,
            'active_rate'      => $activeMemberRate,
        ];

        return view('Dashboard.admin', compact(
            'user',
            'stats',
            'users',
            'projects',
            'articles',
            'messages',
            'chartPeriods',
            'activeMemberStats'
        ));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:120'],
            'npm'      => ['required', 'regex:/^[A-Za-z0-9.-]{5,25}$/', 'unique:users,npm'],
            'address'  => ['required', 'string', 'min:5', 'max:255'],
            'phone'    => ['required', 'regex:/^[0-9+\-\s]{8,18}$/'],
            'email'    => ['required', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', Rule::in(['admin', 'member'])],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'npm.required'      => 'NPM wajib diisi.',
            'npm.regex'         => 'NPM harus berupa kombinasi huruf/angka yang valid (5–25 karakter).',
            'npm.unique'        => 'NPM ini sudah digunakan akun lain.',
            'address.required'  => 'Alamat wajib diisi.',
            'phone.required'    => 'Nomor telepon wajib diisi.',
            'phone.regex'       => 'Format nomor telepon tidak valid.',
            'email.required'    => 'Email wajib diisi.',
            'email.regex'       => 'Format email harus menggunakan pola xxx@xxx.xxx.',
            'email.unique'      => 'Email ini sudah digunakan akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'role.in'           => 'Role harus berupa admin atau member.',
        ]);

        // Model User memiliki cast 'password' => 'hashed'
        User::create($validated);

        return back()->with('dashboard_success', 'Akun baru berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $admin = $this->ensureAdmin();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:120'],
            'npm'      => ['required', 'regex:/^[A-Za-z0-9.-]{5,25}$/', 'unique:users,npm,' . $user->id],
            'address'  => ['required', 'string', 'min:5', 'max:255'],
            'phone'    => ['required', 'regex:/^[0-9+\-\s]{8,18}$/'],
            'email'    => ['required', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role'     => ['required', Rule::in(['admin', 'member'])],
        ], [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'npm.required'     => 'NPM wajib diisi.',
            'npm.regex'        => 'NPM harus berupa kombinasi huruf/angka yang valid (5–25 karakter).',
            'npm.unique'       => 'NPM ini sudah digunakan akun lain.',
            'address.required' => 'Alamat wajib diisi.',
            'phone.required'   => 'Nomor telepon wajib diisi.',
            'phone.regex'      => 'Format nomor telepon tidak valid.',
            'email.required'   => 'Email wajib diisi.',
            'email.regex'      => 'Format email harus menggunakan pola xxx@xxx.xxx.',
            'email.unique'     => 'Email ini sudah digunakan akun lain.',
            'password.min'     => 'Password baru minimal 6 karakter.',
            'role.in'          => 'Role harus berupa admin atau member.',
        ]);

        if ((int) $admin->id === (int) $user->id && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Role akun admin yang sedang login tidak dapat diturunkan.']);
        }

        $userData = Arr::only($validated, ['name', 'npm', 'address', 'phone', 'email', 'role']);

        if (!empty($validated['password'])) {
            $userData['password'] = $validated['password'];
        }

        $user->update($userData);

        return back()->with('dashboard_success', 'Data akun berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $admin = $this->ensureAdmin();

        if ((int) $admin->id === (int) $user->id) {
            return back()->withErrors(['user' => 'Akun admin yang sedang login tidak dapat dihapus.']);
        }

        if (!empty($user->photo) && file_exists(public_path($user->photo))) {
            @unlink(public_path($user->photo));
        }

        $user->delete();

        return back()->with('dashboard_success', 'Akun berhasil dihapus.');
    }

    public function replyMessage(Request $request, ContactMessage $message)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'admin_reply' => ['required', 'string', 'min:2', 'max:3000'],
        ], [
            'admin_reply.required' => 'Isi balasan wajib diisi.',
            'admin_reply.min'      => 'Isi balasan minimal 2 karakter.',
            'admin_reply.max'      => 'Isi balasan maksimal 3000 karakter.',
        ]);

        $replyText = trim($validated['admin_reply']);
        $repliedAt = now();

        $message->forceFill([
            'admin_reply' => $replyText,
            'replied_at'  => $repliedAt,
        ])->save();

        return back()
            ->with('dashboard_success', 'Balasan pesan berhasil disimpan.')
            ->with('active_admin_section', 'messages')
            ->with('replied_message_id', $message->id)
            ->withFragment('adminContactModule');
    }

    public function destroyReply(ContactMessage $message)
    {
        $this->ensureAdmin();

        $message->forceFill([
            'admin_reply' => null,
            'replied_at'  => null,
        ])->save();

        return back()
            ->with('dashboard_success', 'Balasan pesan berhasil dihapus.')
            ->with('active_admin_section', 'messages')
            ->with('replied_message_id', $message->id)
            ->withFragment('adminContactModule');
    }
}