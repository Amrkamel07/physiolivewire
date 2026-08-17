<?php

namespace Database\Seeders;

use App\Models\ClinicalTemplate;
use Illuminate\Database\Seeder;

class ClinicalTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $clinicalTemplates = [
            [
                'type' => ClinicalTemplate::TYPE_TREATMENT,
                'title' => 'Knee Strengthening Session',
                'body_part' => 'Knee',
                'description' => "Patellar mobilization as tolerated.\nQuadriceps activation and VMO facilitation.\nClosed-chain strengthening within pain-free range.\nBalance and gait training according to patient tolerance.",
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'type' => ClinicalTemplate::TYPE_TREATMENT,
                'title' => 'Lumbar Pain Session',
                'body_part' => 'Lower Back',
                'description' => "Soft tissue release for lumbar paraspinals as needed.\nCore activation and pelvic control exercises.\nGentle lumbar mobility within pain-free range.\nEducation about posture and activity modification.",
                'is_active' => true,
                'sort_order' => 20,
            ],
            [
                'type' => ClinicalTemplate::TYPE_TREATMENT,
                'title' => 'Shoulder Mobility Session',
                'body_part' => 'Shoulder',
                'description' => "Scapular stabilization exercises.\nGentle shoulder mobilization according to irritability.\nRotator cuff activation and controlled strengthening.\nPain-free active assisted range of motion.",
                'is_active' => true,
                'sort_order' => 30,
            ],
            [
                'type' => ClinicalTemplate::TYPE_HOME_EXERCISE,
                'title' => 'Knee Home Program',
                'body_part' => 'Knee',
                'description' => "Quad sets: 3 sets of 10 repetitions.\nStraight leg raise if pain-free: 3 sets of 10 repetitions.\nHeel slides: 2 sets of 15 repetitions.\nIce after exercise if swelling or pain increases.",
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'type' => ClinicalTemplate::TYPE_HOME_EXERCISE,
                'title' => 'Lumbar Home Program',
                'body_part' => 'Lower Back',
                'description' => "Pelvic tilts: 2 sets of 15 repetitions.\nBridging: 3 sets of 10 repetitions if pain-free.\nGentle stretching for hamstrings and hip flexors.\nAvoid heavy lifting and prolonged sitting without breaks.",
                'is_active' => true,
                'sort_order' => 20,
            ],
            [
                'type' => ClinicalTemplate::TYPE_HOME_EXERCISE,
                'title' => 'General Mobility Advice',
                'body_part' => null,
                'description' => "Perform exercises slowly and stop if sharp pain appears.\nMaintain regular walking as tolerated.\nAvoid movements that increase symptoms significantly.\nFollow up if pain, numbness, or weakness increases.",
                'is_active' => true,
                'sort_order' => 100,
            ],
        ];

        foreach ($clinicalTemplates as $template) {
            ClinicalTemplate::updateOrCreate(
                [
                    'type' => $template['type'],
                    'title' => $template['title'],
                    'body_part' => $template['body_part'],
                ],
                $template
            );
        }
    }
}
