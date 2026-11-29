<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', [
            'adminUser' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $adminUser = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($adminUser->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ], [
            'current_password.required_with' => 'Kata sandi saat ini wajib diisi untuk mengubah kata sandi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
        ]);

        $adminUser->name = $data['name'];
        $adminUser->email = $data['email'];

        $this->simpanFoto($request, $adminUser);

        if (! empty($data['password'])) {
            $adminUser->password = $data['password'];
        }

        $adminUser->save();

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $adminUser = $request->user();

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        $this->simpanFoto($request, $adminUser);
        $adminUser->save();

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    private function simpanFoto(Request $request, $adminUser): void
    {
        if (! $request->hasFile('photo')) {
            return;
        }

        $fotoLama = $adminUser->photo;
        $adminUser->photo = ImageUpload::storeAsWebp(
            $request->file('photo'),
            'profile',
            ImageUpload::AVATAR_MAX_DIMENSION
        );

        if ($fotoLama && Str::startsWith($fotoLama, 'profile/')) {
            Storage::disk('public')->delete($fotoLama);
        }
    }
}
