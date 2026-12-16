<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        if ($user->role === 'admin') {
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

            return view('dashboard.admin', compact(
                'user',
                'stats',
                'users',
                'projects',
                'articles',
                'messages'
            ));
        }

        $projects = Project::where('user_id', $user->id)->latest()->get();
        $articles = Article::where('user_id', $user->id)->latest()->get();

        return view('Dashboard.member', compact('user', 'projects', 'articles'));
    }

    public function updateProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $validated = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:120'],
            'npm'      => ['required', 'regex:/^[A-Za-z0-9.-]{5,25}$/', 'unique:users,npm,' . $user->id],
            'address'  => ['required', 'string', 'min:5', 'max:255'],
            'phone'    => ['required', 'regex:/^[0-9+\-\s]{8,18}$/'],
            'email'    => ['required', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'photo'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'npm.required'       => 'NPM wajib diisi.',
            'npm.regex'          => 'NPM harus berupa kombinasi huruf/angka yang valid (5–25 karakter).',
            'npm.unique'         => 'NPM ini sudah digunakan akun lain.',
            'address.required'   => 'Alamat wajib diisi.',
            'phone.required'     => 'Nomor telepon wajib diisi.',
            'phone.regex'        => 'Format nomor telepon tidak valid.',
            'email.required'     => 'Email wajib diisi.',
            'email.regex'        => 'Format email harus menggunakan pola xxx@xxx.xxx.',
            'email.unique'       => 'Email ini sudah digunakan akun lain.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'photo.image'        => 'File foto profil harus berupa gambar.',
            'photo.mimes'        => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 20 MB.',
        ]);

        $profileData = Arr::only($validated, ['name', 'npm', 'address', 'phone', 'email']);

        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $usersDir = public_path('image/users');
            if (!is_dir($usersDir)) {
                mkdir($usersDir, 0755, true);
            }

            if (!empty($user->photo) && file_exists(public_path($user->photo))) {
                @unlink(public_path($user->photo));
            }

            $file = $request->file('photo');
            $ext = strtolower((string) $file->getClientOriginalExtension());
            $filename = time() . '_' . uniqid() . ($ext !== '' ? '.' . $ext : '');
            $file->move($usersDir, $filename);
            $profileData['photo'] = 'image/users/' . $filename;
        }

        if (!empty($validated['password'])) {
            $profileData['password'] = Hash::make($validated['password']);
        }

        $user->update($profileData);

        return back()->with('dashboard_success', 'Profil berhasil diperbarui.');
    }

    public function storeProject(Request $request)
{
    $user = User::findOrFail(Auth::id());

    $validated = $request->validate([
        'title'       => ['required', 'string', 'max:150'],
        'category'    => ['required', 'string', 'max:100'],
        'location'    => ['nullable', 'string', 'max:255'],
        'year'        => ['nullable', 'digits:4'],
        'description' => ['nullable', 'string', 'max:2000'],
        'image'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
    ], [
        'title.required'    => 'Judul karya wajib diisi.',
        'category.required' => 'Kategori karya wajib diisi.',
        'year.digits'       => 'Tahun harus 4 digit (misalnya 2026).',
        'image.required'    => 'Gambar karya wajib diunggah.',
        'image.image'       => 'File karya harus berupa gambar.',
        'image.mimes'       => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
        'image.max'         => 'Ukuran gambar maksimal 20 MB.',
    ]);

    $imagePath = null;
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $dir = public_path('image/projects');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image');
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $filename = time() . '_' . uniqid() . ($ext !== '' ? '.' . $ext : '');
        $file->move($dir, $filename);
        $imagePath = 'image/projects/' . $filename;
    }

    Project::create([
        'user_id'     => $user->id,
        'title'       => $validated['title'],
        'category'    => $validated['category'],
        'location'    => $validated['location'] ?? '-',
        'year'        => $validated['year'] ?? date('Y'),
        'description' => $validated['description'] ?? '',
        'image'       => $imagePath,
    ]);

    return back()->with('dashboard_success', 'Karya galeri berhasil ditambahkan.');
}
    public function updateProject(Request $request, Project $project)
    {
        $user = User::findOrFail(Auth::id());
        if ($user->role !== 'admin' && (int) $project->user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'category'    => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ], [
            'title.required'    => 'Judul karya wajib diisi.',
            'category.required' => 'Kategori karya wajib diisi.',
            'image.image'       => 'File karya harus berupa gambar.',
            'image.mimes'       => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'         => 'Ukuran gambar maksimal 20 MB.',
        ]);

        $projectData = Arr::only($validated, ['title', 'category', 'description']);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $dir = public_path('image/projects');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            if (!empty($project->image) && file_exists(public_path($project->image))) {
                @unlink(public_path($project->image));
            }

            $file = $request->file('image');
            $ext = strtolower((string) $file->getClientOriginalExtension());
            $filename = time() . '_' . uniqid() . ($ext !== '' ? '.' . $ext : '');
            $file->move($dir, $filename);
            $projectData['image'] = 'image/projects/' . $filename;
        }

        $project->update($projectData);

        return back()->with('dashboard_success', 'Karya galeri berhasil diperbarui.');
    }

    public function destroyProject(Project $project)
    {
        $user = User::findOrFail(Auth::id());
        if ($user->role !== 'admin' && (int) $project->user_id !== (int) $user->id) {
            abort(403);
        }

        if (!empty($project->image) && file_exists(public_path($project->image))) {
            @unlink(public_path($project->image));
        }

        $project->delete();

        return back()->with('dashboard_success', 'Karya galeri berhasil dihapus.');
    }

    public function storeArticle(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
        ], [
            'title.required'   => 'Judul artikel wajib diisi.',
            'content.required' => 'Isi artikel wajib diisi.',
        ]);

        Article::create([
            'user_id' => $user->id,
            'title'   => $validated['title'],
            'content' => $validated['content'],
        ]);

        return back()->with('dashboard_success', 'Artikel berhasil dipublikasikan.');
    }

    public function updateArticle(Request $request, Article $article)
    {
        $user = User::findOrFail(Auth::id());
        if ($user->role !== 'admin' && (int) $article->user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
        ], [
            'title.required'   => 'Judul artikel wajib diisi.',
            'content.required' => 'Isi artikel wajib diisi.',
        ]);

        $article->update(Arr::only($validated, ['title', 'content']));

        return back()->with('dashboard_success', 'Artikel berhasil diperbarui.');
    }

    public function destroyArticle(Article $article)
    {
        $user = User::findOrFail(Auth::id());
        if ($user->role !== 'admin' && (int) $article->user_id !== (int) $user->id) {
            abort(403);
        }

        $article->delete();

        return back()->with('dashboard_success', 'Artikel berhasil dihapus.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Cookie::queue(Cookie::forget('atelier_remember_user'));

        return redirect()->route('home');
    }
}