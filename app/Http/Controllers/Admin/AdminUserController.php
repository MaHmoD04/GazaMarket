<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AccountRules;
use App\Support\Permissions;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** إدارة فريق الأدمن. للأدمن الأساسي وحده. */
class AdminUserController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->orderByDesc('is_owner')->orderBy('id')->get();

        return view('admin.admins', compact('admins'));
    }

    /** ترقية مستخدم مسجّل */
    public function promote(Request $request)
    {
        $data = $request->validate(['login' => ['required', 'string', 'max:255'], ...$this->permissionRules()]);
        $login = mb_strtolower(trim($data['login']));
        $user = User::where(str_contains($login, '@') ? 'email' : 'username', $login)->first();

        if (! $user || ! $user->isUser()) {
            throw ValidationException::withMessages([
                'login' => $user ? 'هذا الحساب أدمن أو ديليفري ولا يمكن ترقيته.' : 'لا يوجد مستخدم بهذا الاسم أو البريد.',
            ]);
        }
        $user->update(['role' => 'admin']);
        $this->grant($user, $data['permissions']);

        return back()->with('success', "أصبح {$user->name} أدمن في الموقع.");
    }

    /** إنشاء حساب أدمن جديد */
    public function store(Request $request)
    {
        AccountRules::normalize($request);
        $account = [...AccountRules::identity(), ...AccountRules::password()];
        $data = $request->validateWithBag('create', [...$account, ...$this->permissionRules()]);
        $user = User::create([...array_intersect_key($data, $account), 'role' => 'admin']);
        $this->grant($user, $data['permissions']);

        return back()->with('success', "تم إنشاء حساب الأدمن {$user->name}.");
    }

    public function update(Request $request, User $user)
    {
        $this->ensureSubAdmin($user);
        $this->grant($user, $request->validate($this->permissionRules())['permissions']);

        return back()->with('success', "تم تحديث صلاحيات {$user->name}.");
    }

    /** يبقى الحساب موجودًا كمستخدم عادي */
    public function destroy(User $user)
    {
        $this->ensureSubAdmin($user);
        $user->update(['role' => 'user']);
        $this->grant($user, []);

        return back()->with('success', "تمت إزالة {$user->name} من فريق الإدارة.");
    }

    private function permissionRules(): array
    {
        return [
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => [Rule::in(array_keys(Permissions::ALL))],
        ];
    }

    private function ensureSubAdmin(User $user): void
    {
        abort_if(! $user->isAdmin() || $user->isOwner(), 403, 'لا يمكن تعديل هذا الحساب.');
    }

    private function grant(User $user, array $permissions): void
    {
        // خارج fillable عمدًا، حتى لا تصل الصلاحيات من نموذج عادي
        $user->forceFill(['permissions' => array_values($permissions)])->save();
    }
}
