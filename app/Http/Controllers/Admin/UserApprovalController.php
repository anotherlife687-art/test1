<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class UserApprovalController extends Controller
{
    public function approveGuru($id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->requested_role === 'guru' && $user->role === 'siswa') {
            $user->role = 'guru';
            $user->requested_role = null;
            $user->save();

            return redirect()->back()->with('status', 'Guru berhasil disetujui.');
        }

        return redirect()->back()->with('error', 'Permintaan tidak valid.');
    }
}


