<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\UpdateProfileRequest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerAccountController extends Controller
{
    /**
     * Display the customer account profile page.
     */
    public function show(): View
    {
        $user = auth()->user();
        
        return view('customer.account.show', compact('user'));
    }

    /**
     * Update the customer's profile information (name and email).
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $emailChanged = false;
        
        // Check if email is being changed
        if ($user->email !== $request->email) {
            $emailChanged = true;
            $user->email_verified_at = null; // Require email re-verification
        }
        
        // Update name and email
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        
        // If email changed, send verification email
        if ($emailChanged) {
            event(new Registered($user));
            
            return redirect()->route('customer.account.show')
                ->with('success', 'Profil berhasil diperbarui! Email verifikasi telah dikirim ke alamat email baru Anda.');
        }
        
        return redirect()->route('customer.account.show')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Change the customer's password.
     */
    public function changePassword(Request $request): RedirectResponse
    {
        // Validate the request
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'current_password.required' => 'Password saat ini harus diisi.',
            'current_password.current_password' => 'Password saat ini tidak benar.',
            'password.required' => 'Password baru harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);
        
        // Update the password
        $user = auth()->user();
        $user->password = Hash::make($request->password);
        $user->save();
        
        return redirect()->route('customer.account.show')
            ->with('success', 'Password berhasil diubah!');
    }
}
