<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function updateProfil(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Simpan file baru jika ada
    if ($request->hasFile('profile_photo')) {
        // Hapus foto lama jika ada
        if ($user->profile_photo) {
            Storage::delete($user->profile_photo);
        }

        $path = $request->file('profile_photo')->store('profile_photos');
        $user->profile_photo = $path;
    }

    $user->name = $request->name;
    $user->email = $request->email;
    $user->save();

    return back()->with('success', 'Profil berhasil diperbarui.');
}

public function uploadFoto(Request $request)
{
    $request->validate([
        'photo' => 'image|mimes:jpeg,png,jpg|max:2048'
    ]);

     $user = Auth::user();

    if ($request->hasFile('photo')) {
        // Buat nama file unik
        $filename = uniqid() . '.' . $request->photo->getClientOriginalExtension();

        // Simpan ke storage/app/public/profile_photos
        $request->photo->storeAs('profile_photos', $filename, 'public');

        // Hapus foto lama jika ada
        if ($user->profile_photo && Storage::disk('public')->exists('profile_photos/' . $user->profile_photo)) {
            Storage::disk('public')->delete('profile_photos/' . $user->profile_photo);
        }

        // Simpan nama file baru ke DB
        $user->profile_photo = $filename;
        $user->save();
    }

    return back()->with('success', 'Foto profil berhasil diperbarui!');
}

}
