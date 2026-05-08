<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $bookings = $user->bookings()
            ->with(['bookingDetails.service', 'staff'])
            ->latest()
            ->take(5)
            ->get();

        $totalBookings = $user->bookings()->count();
        $completedBookings = $user->bookings()->where('status', 'completed')->count();
        $pendingBookings = $user->bookings()->whereIn('status', ['pending', 'waiting verification', 'approved'])->count();

        return view('customer.profile', compact('user', 'bookings', 'totalBookings', 'completedBookings', 'pendingBookings'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'avatar'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }
            $file = $request->file('avatar');
            $filename = 'avatars/' . uniqid('avatar_') . '.' . $file->getClientOriginalExtension();
            $file->storeAs('', $filename, 'public');
            $validated['avatar'] = $filename;
        } else {
            unset($validated['avatar']);
        }

        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        auth()->user()->update(['password' => Hash::make($request->password)]);

        return redirect()->route('profile.show')->with('success', 'Password berhasil diubah!');
    }
}
