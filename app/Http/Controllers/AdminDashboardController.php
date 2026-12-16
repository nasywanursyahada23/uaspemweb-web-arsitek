<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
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
        $projects = Project::latest()->get();
        $articles = Article::latest()->get();
        $messages = ContactMessage::latest()->get();

        return view('Dashboard.admin', compact(
            'user',
            'stats',
            'users',
            'projects',
            'articles',
            'messages'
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
}