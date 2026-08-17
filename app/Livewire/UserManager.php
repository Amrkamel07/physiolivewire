<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;

    public $search = '';
    public array $passwords = [];
    public array $passwordConfirmations = [];
    public array $names = [];
    public array $emails = [];
    public ?int $editingUserId = null;
    protected $paginationTheme = 'tailwind';

    private function isAdmin(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    // إعادة الترقيم عند كتابة أي حرف جديد في البحث
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function editUser($userId)
    {
        if (!$this->isAdmin() && (int) $userId !== auth()->id()) {
            session()->flash('error', 'ليس لديك صلاحية لتعديل هذا الحساب');
            return;
        }

        $user = $this->isAdmin()
            ? User::findOrFail($userId)
            : User::whereKey(auth()->id())->findOrFail($userId);

        $this->editingUserId = (int) $userId;
        $this->names[$user->id] = $user->name;
        $this->emails[$user->id] = $user->email;
        unset($this->passwords[$user->id], $this->passwordConfirmations[$user->id]);
        $this->resetValidation();
    }

    public function cancelEdit()
    {
        $this->editingUserId = null;
        $this->resetValidation();
    }

    public function updateRole($userId, $newRole)
    {
        // حماية ضد القيم الفارغة
        if (!$newRole) return;

        // التحقق من صلاحية المسؤول
        if (!$this->isAdmin()) {
            session()->flash('error', 'ليس لديك صلاحية لتعديل الرتب');
            return;
        }

        if ((int) $userId === auth()->id()) {
            session()->flash('error', 'لا يمكنك تغيير دور حسابك الحالي من هنا');
            return;
        }

        $user = User::find($userId);
        if ($user) {
            $user->update(['role' => $newRole]);
            session()->flash('success', 'تم تحديث رتبة ' . $user->name . ' بنجاح');
        }
    }

    /**
     * حذف مستخدم
     */
    public function deleteUser($userId)
    {
        if (!$this->isAdmin()) {
            session()->flash('error', 'ليس لديك صلاحية لحذف المستخدمين');
            return;
        }

        if ((int) $userId === auth()->id()) {
            session()->flash('error', 'لا يمكنك حذف حسابك الحالي');
            return;
        }

        $user = User::find($userId);
        if ($user) {
            $user->delete();
            session()->flash('success', 'تم حذف المستخدم بنجاح');
        }
    }

    public function updatePassword($userId)
    {
        if (!$this->isAdmin() && (int) $userId !== auth()->id()) {
            session()->flash('error', 'ليس لديك صلاحية لتغيير كلمات المرور');
            return;
        }

        $this->validate([
            "passwords.$userId" => ['required', 'string', 'min:8', 'same:passwordConfirmations.' . $userId],
            "passwordConfirmations.$userId" => ['required', 'string'],
        ], [
            "passwords.$userId.same" => 'تأكيد كلمة المرور غير مطابق.',
            "passwords.$userId.min" => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
            "passwords.$userId.required" => 'كلمة المرور مطلوبة.',
        ]);

        $user = $this->isAdmin()
            ? User::findOrFail($userId)
            : User::whereKey(auth()->id())->findOrFail($userId);

        $user->update([
            'password' => Hash::make($this->passwords[$userId]),
        ]);

        unset($this->passwords[$userId], $this->passwordConfirmations[$userId]);

        session()->flash('success', 'تم تغيير كلمة مرور ' . $user->name . ' بنجاح');
    }

    public function updateAccount($userId)
    {
        if (!$this->isAdmin() && (int) $userId !== auth()->id()) {
            session()->flash('error', 'ليس لديك صلاحية لتعديل هذا الحساب');
            return;
        }

        $this->validate([
            "names.$userId" => ['required', 'string', 'max:255'],
            "emails.$userId" => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
        ], [
            "names.$userId.required" => 'الاسم مطلوب.',
            "emails.$userId.required" => 'البريد الإلكتروني مطلوب.',
            "emails.$userId.email" => 'البريد الإلكتروني غير صحيح.',
            "emails.$userId.unique" => 'هذا البريد مستخدم بالفعل.',
        ]);

        $user = $this->isAdmin()
            ? User::findOrFail($userId)
            : User::whereKey(auth()->id())->findOrFail($userId);

        $user->update([
            'name' => $this->names[$userId],
            'email' => $this->emails[$userId],
        ]);

        session()->flash('success', 'تم تحديث بيانات الحساب بنجاح');
    }

    public function saveUser($userId)
    {
        if (!$this->isAdmin() && (int) $userId !== auth()->id()) {
            session()->flash('error', 'ليس لديك صلاحية لتعديل هذا الحساب');
            return;
        }

        $rules = [
            "names.$userId" => ['required', 'string', 'max:255'],
            "emails.$userId" => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
        ];

        if (!empty($this->passwords[$userId]) || !empty($this->passwordConfirmations[$userId])) {
            $rules["passwords.$userId"] = ['required', 'string', 'min:8', 'same:passwordConfirmations.' . $userId];
            $rules["passwordConfirmations.$userId"] = ['required', 'string'];
        }

        $this->validate($rules, [
            "names.$userId.required" => 'الاسم مطلوب.',
            "emails.$userId.required" => 'البريد الإلكتروني مطلوب.',
            "emails.$userId.email" => 'البريد الإلكتروني غير صحيح.',
            "emails.$userId.unique" => 'هذا البريد مستخدم بالفعل.',
            "passwords.$userId.same" => 'تأكيد كلمة المرور غير مطابق.',
            "passwords.$userId.min" => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
            "passwords.$userId.required" => 'كلمة المرور مطلوبة.',
        ]);

        $user = $this->isAdmin()
            ? User::findOrFail($userId)
            : User::whereKey(auth()->id())->findOrFail($userId);

        $updates = [
            'name' => $this->names[$userId],
            'email' => $this->emails[$userId],
        ];

        if (!empty($this->passwords[$userId])) {
            $updates['password'] = Hash::make($this->passwords[$userId]);
        }

        $user->update($updates);
        unset($this->passwords[$userId], $this->passwordConfirmations[$userId]);

        $this->editingUserId = null;
        session()->flash('success', 'تم حفظ بيانات المستخدم بنجاح');
    }

    /**
     * دالة معالجة البحث باستخدام $term
     */
    public function applySearch($query)
    {
        $term = '%' . $this->search . '%';

        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', $term)
              ->orWhere('email', 'like', $term);
        });
    }

    public function render()
    {
        // بناء الاستعلام
        $query = $this->isAdmin()
            ? User::query()
            : User::whereKey(auth()->id());

        // تطبيق البحث إذا كان هناك نص مكتوب
        if ($this->search) {
            $query = $this->applySearch($query);
        }

        $users = $query->latest()->paginate(10);

        foreach ($users as $user) {
            $this->names[$user->id] ??= $user->name;
            $this->emails[$user->id] ??= $user->email;
        }

        return view('livewire.user-manager', [
            'users' => $users,
            'isAdmin' => $this->isAdmin(),
        ])->layout('layouts.app');
    }
}
