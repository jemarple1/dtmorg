<?php

namespace App\Http\Controllers\Auth;

use App\Actions\LinkMemberRecordsAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request, LinkMemberRecordsAction $linkRecords): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->lower()->toString(),
            'password' => $request->string('password')->toString(),
            'role' => UserRole::Member,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $linkRecords->handle($user);

        return redirect()
            ->route('account')
            ->with('status', 'Your account is ready. You can track commitments and manage prayer requests here.');
    }
}
