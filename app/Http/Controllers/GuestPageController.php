<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class GuestPageController extends Controller
{
    public function home()
    {
        $projects = Project::orderBy('id', 'asc')->take(3)->get();

        return view('home', compact('projects'));
    }

    public function profil()
    {
        return view('profile');
    }

    public function galery(Request $request)
    {
        $selectedCategory = $request->query('category');

        $categories = Project::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $projects = Project::with('user')
            ->when($selectedCategory, function ($query, $category) {
                $query->where('category', $category);
            })
            ->latest()
            ->get();

        return view('gallery', compact('projects', 'categories', 'selectedCategory'));
    }

    public function contact()
    {
        return view('contactus');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'topic'      => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['nullable', 'string', 'max:100'],
            'email'      => ['required', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/'],
            'phone'      => ['nullable', 'string', 'max:30'],
            'message'    => ['required', 'string', 'max:1000'],
        ], [
            'email.regex' => 'Format email harus berupa xxx@xxx.xxx.',
        ]);

        ContactMessage::create($validated);

        return back()->with(
            'contact_success',
            'Pesan (' . $validated['topic'] . ') Anda telah diterima oleh ATELIER LUMIÈRE.'
        );
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function submitLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route('dashboard'))
                ->with('dashboard_success', 'Selamat datang di Member Dashboard ATELIER LUMIÈRE.');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Email atau password tidak sesuai dengan data akun.',
            ]);
    }

    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email'              => ['required', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/'],
            'npm'                => ['required', 'string'],
            'password'           => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.regex'        => 'Format email harus menggunakan pola xxx@xxx.xxx.',
            'npm.required'       => 'NPM wajib diisi untuk verifikasi akun.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru harus sama.',
        ]);

        $user = User::where('email', trim($validated['email']))
            ->where('npm', trim($validated['npm']))
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email', 'npm'))
                ->withErrors([
                    'email' => 'Kombinasi Email dan NPM tidak ditemukan pada data anggota.',
                ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('login')
            ->withInput(['email' => $user->email])
            ->with('register_success', 'Kata sandi untuk akun ' . $user->email . ' berhasil diperbarui. Silakan login menggunakan password baru.');
    }

    public function showRegister(Request $request)
    {
        if (!$request->session()->has('errors')) {
            $tempPhoto = $request->session()->get('register_temp_photo');
            if ($tempPhoto && file_exists(public_path($tempPhoto))) {
                @unlink(public_path($tempPhoto));
            }

            $request->session()->forget(['register_temp_photo', 'register_temp_photo_name']);
        }

        $captchaCode = $this->generateCaptchaCode($request);
        $captchaImage = $this->renderGdCaptchaImage($captchaCode);
        $captchaFallbackText = $captchaCode;

        return view('register', compact('captchaCode', 'captchaImage', 'captchaFallbackText'));
    }

    public function submitRegister(Request $request)
    {
        $expectedCaptcha = strtoupper((string) $request->session()->get('register_captcha_code', ''));
        $tempPhoto = $request->session()->get('register_temp_photo');

        if ($tempPhoto && !file_exists(public_path($tempPhoto))) {
            $request->session()->forget(['register_temp_photo', 'register_temp_photo_name']);
            $tempPhoto = null;
        }

        $hasNewUpload = $request->hasFile('photo');

        $photoRule = (!$hasNewUpload && $tempPhoto)
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480']
            : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'];

        $validator = Validator::make($request->all(), [
            'nama'     => ['required', 'string', 'min:2', 'max:120'],
            'npm'      => ['required', 'regex:/^[A-Za-z0-9.-]{5,25}$/', 'unique:users,npm'],
            'address'  => ['required', 'string', 'min:5', 'max:255'],
            'telp'     => ['required', 'regex:/^[0-9+\-\s]{8,18}$/'],
            'email'    => ['required', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'photo'    => $photoRule,
            'captcha'  => [
                'required',
                function ($attribute, $value, $fail) use ($expectedCaptcha) {
                    $input = strtoupper(trim((string) $value));
                    if ($expectedCaptcha === '' || !hash_equals($expectedCaptcha, $input)) {
                        $fail('Kode captcha tidak sesuai.');
                    }
                },
            ],
        ], [
            'npm.regex'          => 'NPM harus berupa kombinasi huruf/angka yang valid (5–25 karakter).',
            'npm.unique'         => 'NPM ini sudah terdaftar sebagai anggota.',
            'telp.regex'         => 'Format nomor telepon tidak valid.',
            'email.regex'        => 'Format email harus menggunakan pola xxx@xxx.xxx.',
            'email.unique'       => 'Email ini sudah digunakan oleh akun lain.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password (Pass 2) harus sama dengan Password (Pass 1).',
            'photo.required'     => 'Foto wajib diunggah.',
            'photo.uploaded'     => 'Foto gagal diunggah oleh server PHP. Cek ukuran/format file.',
            'photo.image'        => 'File yang diunggah harus berupa gambar.',
            'photo.mimes'        => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 20 MB.',
        ]);

        if ($validator->fails()) {
            if ($hasNewUpload && !$validator->errors()->has('photo') && $request->file('photo')->isValid()) {
                if ($tempPhoto && file_exists(public_path($tempPhoto))) {
                    @unlink(public_path($tempPhoto));
                }

                $file = $request->file('photo');
                $tempDir = public_path('image/users/temp');
                if (!is_dir($tempDir)) {
                    mkdir($tempDir, 0755, true);
                }

                $ext = strtolower((string) $file->getClientOriginalExtension());
                $tempName = 'temp_' . time() . '_' . uniqid() . ($ext !== '' ? '.' . $ext : '');
                $file->move($tempDir, $tempName);

                $request->session()->put('register_temp_photo', 'image/users/temp/' . $tempName);
                $request->session()->put('register_temp_photo_name', $file->getClientOriginalName());
            }

            return redirect()
                ->route('register')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $photoPath = null;
        $usersDir = public_path('image/users');
        if (!is_dir($usersDir)) {
            mkdir($usersDir, 0755, true);
        }

        if ($hasNewUpload && $request->file('photo')->isValid()) {
            if ($tempPhoto && file_exists(public_path($tempPhoto))) {
                @unlink(public_path($tempPhoto));
            }

            $file = $request->file('photo');
            $ext = strtolower((string) $file->getClientOriginalExtension());
            $filename = time() . '_' . uniqid() . ($ext !== '' ? '.' . $ext : '');
            $file->move($usersDir, $filename);
            $photoPath = 'image/users/' . $filename;
        } elseif ($tempPhoto && file_exists(public_path($tempPhoto))) {
            $ext = strtolower((string) pathinfo($tempPhoto, PATHINFO_EXTENSION));
            $filename = time() . '_' . uniqid() . ($ext !== '' ? '.' . $ext : '');
            $destPath = $usersDir . DIRECTORY_SEPARATOR . $filename;

            if (@rename(public_path($tempPhoto), $destPath)) {
                $photoPath = 'image/users/' . $filename;
            } elseif (@copy(public_path($tempPhoto), $destPath)) {
                @unlink(public_path($tempPhoto));
                $photoPath = 'image/users/' . $filename;
            }
        }

        $user = User::create([
            'name'     => $validated['nama'],
            'npm'      => $validated['npm'],
            'address'  => $validated['address'],
            'phone'    => $validated['telp'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'photo'    => $photoPath,
            'role'     => 'member',
        ]);

        Cookie::queue(Cookie::forget('atelier_remember_user'));

        $request->session()->forget([
            'register_captcha_code',
            'register_temp_photo',
            'register_temp_photo_name',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('dashboard_success', 'Registrasi berhasil! Selamat datang di Member Dashboard ATELIER LUMIÈRE.');
    }

    private function generateCaptchaCode(Request $request): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';

        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $request->session()->put('register_captcha_code', $code);

        return $code;
    }

    private function renderGdCaptchaImage(string $code): string
    {
        if (!function_exists('imagecreatetruecolor')) {
            return '';
        }

        $width = 160;
        $height = 48;
        $img = imagecreatetruecolor($width, $height);

        $bg = imagecolorallocate($img, 24, 24, 24);
        $textColor = imagecolorallocate($img, 245, 245, 245);
        $lineColor = imagecolorallocate($img, 82, 82, 82);
        $dotColor = imagecolorallocate($img, 115, 115, 115);

        imagefill($img, 0, 0, $bg);

        for ($i = 0; $i < 4; $i++) {
            imageline(
                $img,
                random_int(0, $width),
                random_int(0, $height),
                random_int(0, $width),
                random_int(0, $height),
                $lineColor
            );
        }

        for ($i = 0; $i < 60; $i++) {
            imagesetpixel(
                $img,
                random_int(0, $width - 1),
                random_int(0, $height - 1),
                $dotColor
            );
        }

        $x = 18;
        for ($i = 0; $i < strlen($code); $i++) {
            $y = random_int(11, 19);
            imagestring($img, 5, $x, $y, $code[$i], $textColor);
            $x += 26;
        }

        ob_start();
        imagepng($img);
        $pngData = ob_get_clean();
        imagedestroy($img);

        return 'data:image/png;base64,' . base64_encode((string) $pngData);
    }
}