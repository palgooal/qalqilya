<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('roles')
            ->when($request->q, fn($q, $term) =>
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('email', 'like', "%{$term}%")
            )
            ->when($request->role, fn($q, $role) => $q->role($role))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->withCount('businesses')
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(int $id): View
    {
        $user = User::with(['roles', 'businesses'])->withCount(['reviews', 'businesses'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function updateRole(Request $request, int $id): RedirectResponse
    {
        $request->validate(['role' => ['required', 'exists:roles,name']]);

        $user = User::findOrFail($id);
        $user->syncRoles([$request->role]);

        return back()->with('success', 'تم تحديث دور المستخدم.');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:active,suspended,banned']]);

        User::findOrFail($id)->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة المستخدم.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        // لا نحذف الـ Super Admin
        if ($user->hasRole('super_admin')) {
            return back()->with('error', 'لا يمكن حذف Super Admin.');
        }

        $user->delete();
        return back()->with('success', 'تم حذف المستخدم.');
    }
}
