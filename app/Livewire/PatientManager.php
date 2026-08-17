<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Patient;

class PatientManager extends Component
{
    use WithPagination;

    public $search = '';
    public $showForm = false; // تم تغيير المسمى من Modal إلى Form
    public $patientId = null;

    public $name, $phone, $medical_condition, $age, $body_part;
    public $total_sessions = 0;
    public $completed_sessions = 0;

    protected $rules = [
        'name' => 'required|min:3',
        'phone' => 'required',
        'body_part' => 'nullable|string|max:255',
        'total_sessions' => 'required|numeric|min:0',
        'completed_sessions' => 'required|numeric|min:0',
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
                'Ribs / الضلوع',
                'Lumbar Spine / أسفل الظهر',
                'Lower Back / المنطقة القطنية',
                'Sacroiliac Joint / مفصل الحوض الخلفي',
                'Pelvis / الحوض',
                'Coccyx / العصعص',
            ],
            'الطرف العلوي' => [
                'Shoulder / الكتف',
                'Scapula / لوح الكتف',
                'Clavicle / الترقوة',
                'Arm / الذراع',
                'Elbow / الكوع',
                'Forearm / الساعد',
                'Wrist / الرسغ',
                'Hand / اليد',
                'Thumb / الإبهام',
                'Index Finger / السبابة',
                'Middle Finger / الوسطى',
                'Ring Finger / البنصر',
                'Little Finger / الخنصر',
                'Fingers / أصابع اليد',
            ],
            'الطرف السفلي' => [
                'Hip / مفصل الفخذ',
                'Groin / المنطقة الإربية',
                'Gluteal Region / المقعدة',
                'Thigh / الفخذ',
                'Hamstring / العضلات الخلفية للفخذ',
                'Quadriceps / العضلات الأمامية للفخذ',
                'Knee / الركبة',
                'Patella / صابونة الركبة',
                'Calf / السمانة',
                'Shin / عظمة الساق',
                'Ankle / الكاحل',
                'Achilles Tendon / وتر أكيلس',
                'Heel / الكعب',
                'Foot / القدم',
                'Plantar Fascia / اللفافة الأخمصية',
                'Big Toe / إصبع القدم الكبير',
                'Second Toe / إصبع القدم الثاني',
                'Third Toe / إصبع القدم الثالث',
                'Fourth Toe / إصبع القدم الرابع',
                'Little Toe / إصبع القدم الصغير',
                'Toes / أصابع القدم',
            ],
            'تأهيل عام' => [
                'Posture / القوام',
                'Balance / الاتزان',
                'Gait Training / تدريب المشي',
                'Neurological Rehabilitation / تأهيل عصبي',
                'Post-operative Rehabilitation / تأهيل بعد عملية',
                'Sports Injury / إصابة رياضية',
                'General Conditioning / لياقة وتأهيل عام',
            ],
        ];
    }

    public function getBodyPartOptionValuesProperty(): array
    {
        return collect($this->bodyPartOptions)
            ->flatten()
            ->values()
            ->toArray();
    }

    public function toggleForm($id = null)
    {
        // إذا كان الفورم مفتوحاً ونفس المريض، نقوم بإغلاقه
        if ($this->showForm && $this->patientId == $id && $id != null) {
            $this->resetInputFields();
            $this->showForm = false;
            return;
        }

        $this->resetValidation();
        $this->resetInputFields();

        if ($id) {
            $patient = Patient::findOrFail($id);
            $this->patientId = $id;
            $this->name = $patient->name;
            $this->phone = $patient->phone;
            $this->age = $patient->age;
            $this->body_part = $patient->body_part;
            $this->medical_condition = $patient->medical_condition;
            $this->total_sessions = $patient->total_sessions;
            $this->completed_sessions = $patient->completed_sessions;
            $this->showForm = true;
        } else {
            $this->showForm = !$this->showForm;
        }
    }

    public function resetInputFields()
    {
        $this->reset(['name', 'phone', 'age', 'body_part', 'medical_condition', 'total_sessions', 'completed_sessions', 'patientId']);
    }

    public function save()
    {
        $this->validate();

        Patient::updateOrCreate(['id' => $this->patientId], [
            'name' => $this->name,
            'phone' => $this->phone,
            'age' => $this->age,
            'body_part' => $this->body_part,
            'medical_condition' => $this->medical_condition,
            'total_sessions' => $this->total_sessions,
            'completed_sessions' => $this->completed_sessions,
        ]);

        $this->showForm = false;
        $this->resetInputFields();
        session()->flash('message', 'تم حفظ بيانات المريض بنجاح.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        Patient::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.patient-manager', [
            'patients' => Patient::query()
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                })
                ->latest()
                ->paginate(10),
            'bodyPartOptions' => $this->bodyPartOptions,
            'bodyPartOptionValues' => $this->bodyPartOptionValues,
        ])->layout('layouts.app')->title('إدارة المرضى - Habeeb Center');
    }
}
