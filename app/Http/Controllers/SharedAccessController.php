<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Shared access (joint finances): a primary account owner can invite other
 * people to log in with their own credentials and share the same financial
 * data. Members are linked via users.owner_id and never seed their own data.
 */
class SharedAccessController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensurePrimary($request);

        return view('shared-access.index', [
            'members' => $request->user()->members()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensurePrimary($request);
        $owner = $request->user();

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $member = User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => Hash::make($data['password']),
            'owner_id'          => $owner->id,
            'currency'          => $owner->currency,
            'timezone'          => $owner->timezone,
            'theme'             => $owner->theme,
            'email_verified_at' => now(),
        ]);

        $member->assignRole('user');
        // Intentionally NOT seeding defaults — the member shares the owner's
        // accounts, categories and cash wallet.

        return back()->with('success', "{$member->name} ko add kar diya — ab ye apne email/password se login karke same data manage kar sakte hain.");
    }

    public function destroy(Request $request, User $member): RedirectResponse
    {
        $this->ensurePrimary($request);

        // Can only remove a member linked to the current owner.
        abort_unless((int) $member->owner_id === (int) $request->user()->id, 403);

        $member->delete();

        return back()->with('success', "{$member->name} ko hata diya — ab inhe aapka data access nahi hoga.");
    }

    private function ensurePrimary(Request $request): void
    {
        abort_unless(
            $request->user()->isPrimary(),
            403,
            'Sirf primary account hi shared access manage kar sakta hai.'
        );
    }
}
