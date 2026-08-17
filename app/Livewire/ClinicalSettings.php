<?php

namespace App\Livewire;

use App\Models\ClinicalTemplate;
use Livewire\Component;
use Livewire\WithPagination;

class ClinicalSettings extends Component
{
    use WithPagination;

    public string $search = '';
    public string $typeFilter = '';
    public string $statusFilter = '';

    public ?int $editingId = null;

    public array $form = [
        'type' => ClinicalTemplate::TYPE_TREATMENT,
        'title' => '',
        'body_part' => '',
        'description' => '',
        'is_active' => true,
        'sort_order' => 0,
    ];

    protected function rules(): array
    {
        return [
            'form.type' => ['required', 'string', 'in:treatment,home_exercise'],
            'form.title' => ['required', 'string', 'max:255'],
            'form.body_part' => ['nullable', 'string', 'max:255'],
            'form.description' => ['required', 'string', 'max:5000'],
            'form.is_active' => ['boolean'],
            'form.sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    protected array $validationAttributes = [
        'form.type' => 'نوع القالب',
        'form.title' => 'عنوان القالب',
        'form.body_part' => 'منطقة الجسم',
        'form.description' => 'المحتوى',
        'form.is_active' => 'الحالة',
        'form.sort_order' => 'الترتيب',
    ];

    public function getBodyPartOptionsProperty(): array
    {
        return [
            'الرأس والرقبة' => [
                'TMJ / مفصل الفك',
                'Headache / صداع عضلي',
                'Cervical Spine / فقرات الرقبة',
                'Neck / الرقبة',
                'Upper Trapezius / العضلة شبه المنحرفة',
            ],
            'الظهر والحوض' => [
                'Thoracic Spine / فقرات الظهر',
                'Lumbar Spine / أسفل الظهر',
                'Lower Back / المنطقة القطنية',
                'Sacroiliac Joint / مفصل الحوض الخلفي',
                'Pelvis / الحوض',
                'Coccyx / العصعص',
            ],
            'الطرف العلوي' => [
                'Shoulder / الكتف',
                'Scapula / لوح الكتف',
                'Elbow / الكوع',
                'Wrist / الرسغ',
                'Hand / اليد',
                'Thumb / الإبهام',
                'Fingers / أصابع اليد',
            ],
            'الطرف السفلي' => [
                'Hip / مفصل الفخذ',
                'Thigh / الفخذ',
                'Knee / الركبة',
                'Patella / صابونة الركبة',
                'Calf / السمانة',
                'Ankle / الكاحل',
                'Achilles Tendon / وتر أكيلس',
                'Heel / الكعب',
                'Foot / القدم',
                'Plantar Fascia / اللفافة الأخمصية',
                'Big Toe / إصبع القدم الكبير',
                'Toes / أصابع القدم',
            ],
            'تأهيل عام' => [
                'Posture / القوام',
                'Balance / الاتزان',
                'Gait Training / تدريب المشي',
                'Neurological Rehabilitation / تأهيل عصبي',
                'Post-operative Rehabilitation / تأهيل بعد عملية',
                'Sports Injury / إصابة رياضية',
            ],
        ];
    }

    public function getBodyPartOptionValuesProperty(): array
    {
        return collect($this->bodyPartOptions)->flatten()->values()->toArray();
    }

    public function setTemplateType(string $type): void
    {
        if (! in_array($type, [ClinicalTemplate::TYPE_TREATMENT, ClinicalTemplate::TYPE_HOME_EXERCISE], true)) {
            return;
        }

        $this->form['type'] = $type;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function resetForm(): void
    {
        $this->editingId = null;

        $this->form = [
            'type' => ClinicalTemplate::TYPE_TREATMENT,
            'title' => '',
            'body_part' => '',
            'description' => '',
            'is_active' => true,
            'sort_order' => 0,
        ];

        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate();

        $payload = [
            'type' => $this->form['type'],
            'title' => trim($this->form['title']),
            'body_part' => $this->form['body_part'] ? trim($this->form['body_part']) : null,
            'description' => trim($this->form['description']),
            'is_active' => (bool) $this->form['is_active'],
            'sort_order' => (int) $this->form['sort_order'],
        ];

        if ($this->editingId) {
            ClinicalTemplate::findOrFail($this->editingId)->update($payload);
        } else {
            ClinicalTemplate::create($payload);
        }

        session()->flash(
            'success',
            $this->editingId ? 'تم تحديث القالب بنجاح.' : 'تم إضافة القالب بنجاح.'
        );

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $template = ClinicalTemplate::findOrFail($id);

        $this->editingId = $template->id;

        $this->form = [
            'type' => $template->type,
            'title' => $template->title,
            'body_part' => $template->body_part ?? '',
            'description' => $template->description,
            'is_active' => (bool) $template->is_active,
            'sort_order' => (int) $template->sort_order,
        ];

        $this->resetValidation();
    }

    public function toggleStatus(int $id): void
    {
        $template = ClinicalTemplate::findOrFail($id);

        $template->update([
            'is_active' => ! $template->is_active,
        ]);

        session()->flash('success', 'تم تغيير حالة القالب بنجاح.');
    }

    public function delete(int $id): void
    {
        ClinicalTemplate::findOrFail($id)->delete();

        session()->flash('success', 'تم حذف القالب بنجاح.');

        if ($this->editingId === $id) {
            $this->resetForm();
        }
    }

    public function duplicate(int $id): void
    {
        $template = ClinicalTemplate::findOrFail($id);

        ClinicalTemplate::create([
            'type' => $template->type,
            'title' => $template->title . ' - Copy',
            'body_part' => $template->body_part,
            'description' => $template->description,
            'is_active' => false,
            'sort_order' => $template->sort_order + 1,
        ]);

        session()->flash('success', 'تم نسخ القالب بنجاح.');
    }

    public function render()
    {
        $treatmentCount = ClinicalTemplate::where('type', ClinicalTemplate::TYPE_TREATMENT)->count();
        $exerciseCount = ClinicalTemplate::where('type', ClinicalTemplate::TYPE_HOME_EXERCISE)->count();
        $inactiveCount = ClinicalTemplate::where('is_active', false)->count();

        $templates = ClinicalTemplate::query()
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('body_part', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->typeFilter, fn ($query) => $query->where('type', $this->typeFilter))
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter === 'active');
            })
            ->orderBy('type')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10);

        return view('livewire.clinical-settings', [
            'templates' => $templates,
            'types' => ClinicalTemplate::types(),
            'bodyPartOptions' => $this->bodyPartOptions,
            'bodyPartOptionValues' => $this->bodyPartOptionValues,
            'treatmentCount' => $treatmentCount,
            'exerciseCount' => $exerciseCount,
            'inactiveCount' => $inactiveCount,
        ])->layout('layouts.app');
    }
}
