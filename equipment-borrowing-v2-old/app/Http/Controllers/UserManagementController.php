<?php

namespace App\Http\Controllers;

use App\Enums\BorrowerType;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $users = User::query()
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%{$t}%")->orWhere('email', 'like', "%{$t}%")))
            ->when($request->query('role'), fn ($q, $v) => $q->where('role', $v))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('borrowing.users.index', ['users' => $users, 'roles' => UserRole::cases()]);
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('borrowing.users.form', $this->formData(new User()));
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $data = $this->validated($request) + $request->validate(['password' => ['required', 'string', 'min:8']]);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        $user = User::create($data);
        $audit->log('user.created', $user, "Account {$user->email} created with role {$user->role->value}.");

        return redirect()->route('users.index')->with('success', 'Account created.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('borrowing.users.form', $this->formData($user));
    }

    public function update(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('update', $user);

        $data = $this->validated($request, $user);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->validate(['password' => ['string', 'min:8']])['password']);
        }

        if ($user->is($request->user())) {
            // Admins cannot demote or lock themselves out.
            $data['role'] = UserRole::Admin->value;
            $data['is_active'] = true;
        } else {
            $data['is_active'] = $request->boolean('is_active');
        }

        $user->update($data);
        $audit->log('user.updated', $user, "Account {$user->email} updated.");

        return redirect()->route('users.index')->with('success', 'Account updated.');
    }

    public function toggle(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('update', $user);

        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => ! $user->isActive()]);
        $state = $user->isActive() ? 'activated' : 'deactivated';
        $audit->log("user.{$state}", $user, "Account {$user->email} {$state}.");

        return back()->with('success', "Account {$state}.");
    }

    private function formData(User $user): array
    {
        return ['user' => $user, 'roles' => UserRole::cases(), 'types' => BorrowerType::cases()];
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'borrower_type' => ['nullable', Rule::enum(BorrowerType::class)],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
