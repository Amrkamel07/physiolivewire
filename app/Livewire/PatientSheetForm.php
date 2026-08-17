<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\PatientSheet;
use Livewire\Component;

class PatientSheetForm extends Component
{
    public Patient $patient;
    public ?PatientSheet $sheetModel = null;

    public string $sheetType = 'lumbar';
    public array $items = [];
    public ?string $notes = null;

    public array $colors = [
        'red' => 'Red',
        'green' => 'Green',
        'black' => 'Black',
        'grey' => 'Grey',
        'pink' => 'Pink',
        'yellow' => 'Yellow',
    ];

    public array $sheetTypes = [
        'lumbar' => 'Lumbar SHEET',
        'knee' => 'KNEE SHEET',
        'cervical_shoulder' => 'Cervical & Shoulder SHEET',
    ];

    public array $sheets = [];

    public function mount(Patient $patient, ?PatientSheet $sheet = null): void
    {
        $this->patient = $patient;
        $this->sheets = self::templates();

        if ($sheet && $sheet->exists) {
            abort_if((int) $sheet->patient_id !== (int) $patient->id, 404);
            $this->sheetModel = $sheet;
            $this->sheetType = $sheet->sheet_type;
            $this->items = $sheet->items ?? [];
            $this->notes = $sheet->notes;
        }

        $this->prepareItems();
    }

    public function updatedSheetType(): void
    {
        $this->items = [];
        $this->notes = null;
        $this->prepareItems();
    }

    public function prepareItems(): void
    {
        foreach ($this->sheets[$this->sheetType]['sections'] as $sectionKey => $section) {
            foreach ($section['items'] as $itemKey => $item) {
                if (! isset($this->items[$sectionKey][$itemKey])) {
                    $this->items[$sectionKey][$itemKey] = [
                        'checked' => false,
                        'color' => 'black',
                        'text' => '',
                        'value' => '',
                        'values' => [],
                    ];
                }
            }
        }
    }

    public function save(): void
    {
        $data = [
            'patient_id' => $this->patient->id,
            'sheet_type' => $this->sheetType,
            'items' => $this->items,
            'notes' => $this->notes,
        ];

        if ($this->sheetModel) {
            $this->sheetModel->update($data);
        } else {
            $this->sheetModel = PatientSheet::create($data);
        }

        session()->flash('success', 'تم حفظ الشيت بنجاح');
        $this->redirectRoute('patients.sheets.index', $this->patient);
    }

    public static function templates(): array
    {
        return [
            'lumbar' => [
                'title' => 'Lumbar SHEET',
                'sections' => [
                    'electro' => ['title' => 'Electro:', 'columns' => 3, 'items' => [
                        'us' => ['label' => 'U.S'], 'hp' => ['label' => 'H.P'], 'if' => ['label' => 'IF'],
                    ]],
                    'manual' => ['title' => 'Manual:', 'columns' => 1, 'items' => [
                        'soft_tissue_release' => ['label' => 'Soft Tissue release'],
                    ]],
                    'exercises' => ['title' => 'Exercises:', 'columns' => 1, 'items' => [
                        'bilateral_leg_extension' => ['label' => 'Bilateral Leg Extension'],
                        'bridging' => ['label' => 'Bridging'],
                        'mcgill' => ['label' => 'McGill'],
                        'clamshell' => ['label' => 'Clamshell'],
                        'stretching' => ['label' => 'Stretching', 'type' => 'text', 'placeholder' => 'Write note'],
                    ]],
                    'gym' => ['title' => 'Gym Ex.:', 'columns' => 1, 'items' => [
                        'bike' => ['label' => 'Bike', 'type' => 'multi_text', 'fields' => [
                            'minutes' => 'Min',
                            'seat_level' => 'Seat level',
                        ]],
                        'leg_press' => ['label' => 'Leg press', 'type' => 'multi_text', 'fields' => [
                            'kg' => 'Kg',
                            'seat_level' => 'Seat level',
                        ]],
                        'balance' => ['label' => 'Balance:'],
                        'anteropost' => ['label' => 'Anteropost.', 'small' => true],
                        'mediolat' => ['label' => 'Mediolat.', 'small' => true],
                        'scale' => ['label' => 'Scale'],
                    ]],
                    'gait' => ['title' => 'Gait training:', 'columns' => 3, 'items' => [
                        'forward' => ['label' => 'Forward', 'small' => true],
                        'backward' => ['label' => 'backward', 'small' => true],
                        'cones' => ['label' => 'Cones', 'type' => 'choice', 'options' => [
                            'with' => 'with cones',
                            'without' => 'without cones',
                        ]],
                    ]],
                    'other' => ['title' => '', 'columns' => 1, 'items' => [
                        'treadmill' => ['label' => 'Treadmill'],
                        'notes' => ['label' => 'Notes:'],
                    ]],
                ],
            ],
            'knee' => [
                'title' => 'KNEE SHEET',
                'sections' => [
                    'electro' => ['title' => 'Electro:', 'columns' => 4, 'items' => [
                        'us' => ['label' => 'U.S'], 'laser' => ['label' => 'Laser'], 'if' => ['label' => 'IF'],
                        'nmes_kotz' => ['label' => 'NMES / KOTZ'], 'hp' => ['label' => 'H.P'], 'ice' => ['label' => 'Ice'],
                        'positional_supine_extension' => ['label' => 'Positional Supine Extension'],
                        'positional_prone_hanging' => ['label' => 'Positional Prone Hanging'],
                    ]],
                    'exercises' => ['title' => 'Exercises:', 'columns' => 3, 'items' => [
                        'quad_sets' => ['label' => 'Quad sets'],
                        'slr' => ['label' => 'SLR', 'color_required' => true],
                        'core_ex' => ['label' => 'Core Ex.'],
                        'knee_extension' => ['label' => 'Knee extension:', 'inline_group' => [
                            'deg_90_60',
                            'deg_90_0',
                            'deg_30_0',
                        ]],
                        'deg_90_60' => ['label' => '90°-60°', 'small' => true, 'inline_child' => true],
                        'deg_90_0' => ['label' => '90°-0°', 'small' => true, 'inline_child' => true],
                        'deg_30_0' => ['label' => '30°-0°', 'small' => true, 'inline_child' => true],
                        'auto_passive_flexion' => ['label' => 'Auto passive flexion'],
                        'auto_passive_extension' => ['label' => 'Auto passive extension'],
                        'mobilization' => ['label' => 'Mobilization', 'type' => 'text', 'placeholder' => 'Write note'],
                        'stretching' => ['label' => 'Stretching', 'type' => 'text', 'placeholder' => 'Write note'],
                        'hamstring_curl' => ['label' => 'Hamstring curl'],
                        'clamshell' => ['label' => 'Clamshell'],
                    ]],
                    'gym' => ['title' => 'Gym Ex.:', 'columns' => 3, 'items' => [
                        'theraband_3d' => ['label' => 'TheraBand 3D', 'type' => 'text', 'placeholder' => 'Write note', 'color_required' => true],
                        'vmo' => ['label' => 'VMO'], 'bike' => ['label' => 'Bike'], 'balance' => ['label' => 'Balance:', 'inline_group' => [
                            'anteropost',
                            'mediolat',
                        ]],
                        'anteropost' => ['label' => 'Anteropost.', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'mediolat' => ['label' => 'mediolat.', 'small' => true, 'inline_child' => true, 'underline' => true], 'scale' => ['label' => 'Scale'],
                        'leg_press' => ['label' => 'Leg press'], 'single_leg_press' => ['label' => 'Single leg press'],
                        'calf_stretch' => ['label' => 'Calf stretch'], 'heel_rise' => ['label' => 'Heel rise'],
                        'single_limp' => ['label' => 'Single limp'], 'squat' => ['label' => 'Squat:', 'inline_group' => [
                            'on_floor',
                            'on_scale',
                            'on_balance_board',
                            'on_trampoline',
                        ]],
                        'on_floor' => ['label' => 'on floor', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'on_scale' => ['label' => 'on scale', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'on_balance_board' => ['label' => 'on balance board', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'on_trampoline' => ['label' => 'on trampoline', 'small' => true, 'inline_child' => true, 'underline' => true],
                    ]],
                    'gait' => ['title' => 'Gait training:', 'columns' => 4, 'items' => [
                        'forward' => ['label' => 'Forward', 'small' => true], 'backward' => ['label' => 'backward', 'small' => true],
                        'cones' => ['label' => 'Cones', 'type' => 'choice', 'options' => [
                            'with' => 'with cones',
                            'without' => 'without cones',
                        ]],
                    ]],
                    'other' => ['title' => '', 'columns' => 1, 'items' => [
                        'treadmill' => ['label' => 'Treadmill'], 'ice_post' => ['label' => 'Ice post'], 'notes' => ['label' => 'Notes:'],
                    ]],
                ],
            ],
            'cervical_shoulder' => [
                'title' => 'Cervical & Shoulder SHEET',
                'sections' => [
                    'electro' => ['title' => 'Electro:', 'columns' => 4, 'items' => [
                        'us' => ['label' => 'U.S'], 'laser' => ['label' => 'Laser'], 'if' => ['label' => 'IF'],
                        'nmes_kotz' => ['label' => 'NMES / KOTZ'], 'hp' => ['label' => 'H.P'],
                    ]],
                    'manual' => ['title' => 'Manual:', 'columns' => 2, 'items' => [
                        'soft_tissue_release' => ['label' => 'Soft Tissue release'],
                        'suboccipital_release' => ['label' => 'Suboccipital release'],
                    ]],
                    'exercises' => ['title' => 'Exercises:', 'columns' => 3, 'items' => [
                        'theraband' => ['label' => 'TheraBand', 'type' => 'text', 'placeholder' => 'Write note', 'inline_group' => [
                            'supine',
                            'standing',
                        ]],
                        'supine' => ['label' => 'Supine', 'small' => true, 'color_required' => true, 'inline_child' => true, 'underline' => true],
                        'standing' => ['label' => 'Standing', 'small' => true, 'color_required' => true, 'inline_child' => true, 'underline' => true],
                        'scapular_stabilization' => ['label' => 'Scapular Stabilization:', 'inline_group' => [
                            'prone_extension',
                            't_flexion',
                            't_extension',
                            'v_flexion',
                            'v_extension',
                        ]],
                        'prone_extension' => ['label' => 'Prone extension', 'small' => true, 'inline_child' => true, 'underline' => true],
                        't_flexion' => ['label' => 'T flexion', 'small' => true, 'inline_child' => true, 'underline' => true],
                        't_extension' => ['label' => 'T extension', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'v_flexion' => ['label' => 'V flexion', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'v_extension' => ['label' => 'V extension', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'rowing' => ['label' => 'Rowing:', 'inline_group' => [
                            'sitting',
                            'upward',
                        ]],
                        'sitting' => ['label' => 'Sitting', 'small' => true, 'color_required' => true, 'inline_child' => true, 'underline' => true],
                        'upward' => ['label' => 'Upward', 'small' => true, 'color_required' => true, 'inline_child' => true, 'underline' => true],
                        'core' => ['label' => 'Core:', 'inline_group' => [
                            'chin_in_ex',
                            'ball_ex',
                        ]],
                        'chin_in_ex' => ['label' => 'Chin in Ex.', 'type' => 'text', 'placeholder' => 'Write note', 'small' => true, 'inline_child' => true, 'underline' => true],
                        'ball_ex' => ['label' => 'Ball Ex.', 'type' => 'text', 'placeholder' => 'Write note', 'small' => true, 'inline_child' => true, 'underline' => true],
                    ]],
                    'other' => ['title' => '', 'columns' => 1, 'items' => [
                        'ice_post' => ['label' => 'Ice post'], 'notes' => ['label' => 'Notes:'],
                    ]],
                ],
            ],
        ];
    }

    public function render()
    {
        return view('livewire.patient-sheet-form')->layout('layouts.app');
    }
}
