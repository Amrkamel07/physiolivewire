<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\Transaction;
use App\Models\Offer;
use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. SEED USERS (Using updateOrCreate to prevent Duplicate Entry errors)
        // 1. SEED 15 USERS (Fixed and Expanded)
$users = [
    // Admins
    ['name' => 'Dr. mohamed habib', 'email' => 'mohamed@physio.com', 'password' => bcrypt('password123'), 'role' => 'admin'],
    ['name' => 'eng amr', 'email' => 'amr@physio.com', 'password' => bcrypt('password123'), 'role' => 'admin'],

    // Doctors / Specialists
    ['name' => 'Dr. Ahmed Salem', 'email' => 'ahmed.salem@physio.com', 'password' => bcrypt('password123'), 'role' => 'doctor'],
    ['name' => 'Dr. Sara Yassin', 'email' => 'sara.yassin@physio.com', 'password' => bcrypt('password123'), 'role' => 'doctor'],
    ['name' => 'Dr. Khaled Nour', 'email' => 'khaled.nour@physio.com', 'password' => bcrypt('password123'), 'role' => 'doctor'],
    ['name' => 'Dr. Mona Hegazy', 'email' => 'mona.hegazy@physio.com', 'password' => bcrypt('password123'), 'role' => 'doctor'],
    ['name' => 'Dr. Tarek Fouad', 'email' => 'tarek.fouad@physio.com', 'password' => bcrypt('password123'), 'role' => 'doctor'],
    ['name' => 'Dr. Laila Hassan', 'email' => 'laila.hassan@physio.com', 'password' => bcrypt('password123'), 'role' => 'doctor'],

    // Reception & Staff
    ['name' => 'Reception Desk', 'email' => 'staff@physio.com', 'password' => bcrypt('password123'), 'role' => 'receptionist'],
    ['name' => 'Mariam Ali', 'email' => 'mariam.ali@physio.com', 'password' => bcrypt('password123'), 'role' => 'receptionist'],
    ['name' => 'Hossam Bakr', 'email' => 'hossam.bakr@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'Nermine Gad', 'email' => 'nermine.gad@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'Nermine ', 'email' => 'nermine@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'ahmed Gad', 'email' => 'ahmed@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'saed ', 'email' => 'saed@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'omar', 'email' => 'omar@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'ali', 'email' => 'ali@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'ahmed', 'email' => 'ahmed@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'khalid', 'email' => 'khalid@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'fares', 'email' => 'fares@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'amr', 'email' => 'amrmohaa@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'hany', 'email' => 'hany@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'Finance Manager', 'email' => 'finance@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
    ['name' => 'Night Shift', 'email' => 'night@physio.com', 'password' => bcrypt('password123'), 'role' => 'user'],
];

foreach ($users as $userData) {
    User::updateOrCreate(['email' => $userData['email']], $userData);
}

        // 2. SEED PHYSIO EQUIPMENT
        $equipments = [
            ['name' => 'Shockwave Therapy Machine', 'qty_good' => 2, 'qty_repair' => 0, 'qty_replace' => 0],
            ['name' => 'Ultrasound Therapy Unit', 'qty_good' => 5, 'qty_repair' => 1, 'qty_replace' => 0],
            ['name' => 'Shortwave Diathermy', 'qty_good' => 1, 'qty_repair' => 0, 'qty_replace' => 1],
            ['name' => 'TENS Machine (4 Channels)', 'qty_good' => 8, 'qty_repair' => 2, 'qty_replace' => 0],
            ['name' => 'Therapeutic Laser (Class IV)', 'qty_good' => 2, 'qty_repair' => 0, 'qty_replace' => 0],
            ['name' => 'Cervical Traction Unit', 'qty_good' => 3, 'qty_repair' => 0, 'qty_replace' => 0],
            ['name' => 'Lumbar Traction Table', 'qty_good' => 2, 'qty_repair' => 1, 'qty_replace' => 0],
            ['name' => 'Electronic Treadmill', 'qty_good' => 3, 'qty_repair' => 0, 'qty_replace' => 0],
            ['name' => 'Stationary Exercise Bike', 'qty_good' => 4, 'qty_repair' => 0, 'qty_replace' => 1],
            ['name' => 'Parallel Bars (3 meters)', 'qty_good' => 1, 'qty_repair' => 0, 'qty_replace' => 0],
            ['name' => 'Wobble Balance Board', 'qty_good' => 10, 'qty_repair' => 0, 'qty_replace' => 2],
            ['name' => 'Resistance Band Set', 'qty_good' => 20, 'qty_repair' => 0, 'qty_replace' => 5],
            ['name' => 'Infrared Heat Lamp', 'qty_good' => 6, 'qty_repair' => 1, 'qty_replace' => 0],
            ['name' => 'Hydrocollator (Hot Pack Tank)', 'qty_good' => 2, 'qty_repair' => 0, 'qty_replace' => 0],
            ['name' => 'Gymnastic Ball (Pro Series)', 'qty_good' => 12, 'qty_repair' => 0, 'qty_replace' => 3],
        ];

        foreach ($equipments as $item) {
            Equipment::create($item);
        }

        // Add bulk equipment for dashboard testing
        Equipment::factory(500)->create();

        // 3. SEED PATIENTS
        $patients = [
            ['name' => 'Ahmed Mansour', 'phone' => '01012345678', 'medical_condition' => 'Post-ACL Surgery', 'total_sessions' => 12, 'completed_sessions' => 4, 'age' => 28, 'body_part' => 'Knee'],
            ['name' => 'Mona El-Sayed', 'phone' => '01122334455', 'medical_condition' => 'Herniated Disc (L4-L5)', 'total_sessions' => 10, 'completed_sessions' => 8, 'age' => 45, 'body_part' => 'Lower Back'],
            ['name' => 'Khaled Zaki', 'phone' => '01233445566', 'medical_condition' => 'Frozen Shoulder', 'total_sessions' => 8, 'completed_sessions' => 2, 'age' => 52, 'body_part' => 'Shoulder'],
            ['name' => 'Sara Hassan', 'phone' => '01555667788', 'medical_condition' => 'Cervical Spondylosis', 'total_sessions' => 6, 'completed_sessions' => 6, 'age' => 38, 'body_part' => 'Neck'],
            ['name' => 'Youssef Ali', 'phone' => '01099887766', 'medical_condition' => 'Ankle Sprain (Grade 2)', 'total_sessions' => 5, 'completed_sessions' => 0, 'age' => 22, 'body_part' => 'Ankle'],
            ['name' => 'Nermine Fawzy', 'phone' => '01144556677', 'medical_condition' => 'Carpal Tunnel Syndrome', 'total_sessions' => 10, 'completed_sessions' => 3, 'age' => 31, 'body_part' => 'Wrist'],
            ['name' => 'Tarek Hegazy', 'phone' => '01277889900', 'medical_condition' => 'Sciatica', 'total_sessions' => 12, 'completed_sessions' => 1, 'age' => 50, 'body_part' => 'Spine'],
            ['name' => 'Laila Ibrahim', 'phone' => '01011223344', 'medical_condition' => 'Plantar Fasciitis', 'total_sessions' => 4, 'completed_sessions' => 4, 'age' => 29, 'body_part' => 'Foot'],
            ['name' => 'Omar Abdelaziz', 'phone' => '01500998877', 'medical_condition' => 'Tennis Elbow', 'total_sessions' => 6, 'completed_sessions' => 5, 'age' => 34, 'body_part' => 'Elbow'],
            ['name' => 'Fatma Roushdy', 'phone' => '01122112211', 'medical_condition' => 'Osteoarthritis', 'total_sessions' => 20, 'completed_sessions' => 15, 'age' => 65, 'body_part' => 'Knee'],
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }

        // Add 2000 random patients for clinic volume
        Patient::factory(2000)->create();

        // 3.5 SEED CLINICAL SETTINGS TEMPLATES
        $this->call(ClinicalTemplateSeeder::class);

        // 4. SEED OFFERS (Marketing deals)
        Offer::factory(10)->create();

        // 5. SEED TRANSACTIONS (Required for Appointments if linking them)
        $transactions = [
            ['type' => 'revenue', 'amount' => 1200, 'category' => 'Session Package', 'notes' => 'Initial payment'],
            ['type' => 'revenue', 'amount' => 150, 'category' => 'Single Session', 'notes' => 'Standard fee'],
            ['type' => 'expense', 'amount' => 450, 'category' => 'Maintenance', 'notes' => 'TENS Electrodes'],
            ['type' => 'revenue', 'amount' => 2000, 'category' => 'Premium Package', 'notes' => 'Full recovery'],
            ['type' => 'expense', 'amount' => 120, 'category' => 'Supplies', 'notes' => 'Ultrasound Gel'],
            ['type' => 'revenue', 'amount' => 500, 'category' => 'Deposit', 'notes' => 'Advance booking'],
            ['type' => 'expense', 'amount' => 800, 'category' => 'Electricity', 'notes' => 'Clinic Bill'],
            ['type' => 'revenue', 'amount' => 300, 'category' => 'Consultation', 'notes' => 'Diagnosis'],
            ['type' => 'revenue', 'amount' => 450, 'category' => 'Session Fee', 'notes' => 'Follow-up'],
            ['type' => 'expense', 'amount' => 200, 'category' => 'Cleaning', 'notes' => 'Supplies'],
        ];

  // ... 5. SEED TRANSACTIONS
foreach ($transactions as $trans) {
    Transaction::create(array_merge($trans, [
        // Forced string format
        'created_at' => now()->subDays(rand(1, 30))->format('Y-m-d H:i:s'),
        'updated_at' => now()->format('Y-m-d H:i:s'),
    ]));
}

// Bulk transactions
Transaction::factory(200)->create();


        // 6. SEED APPOINTMENTS (Requires Patients and Transactions)
        Appointment::factory(300)->create();

        // 7. SEED RESERVATIONS (Leads/Landing Page)
        $reservations = [
            ['name' => 'Hassan Salem', 'phone' => '01000111222', 'pain_area' => 'Neck Stiffness', 'status' => 'pending'],
            ['name' => 'Amira Gad', 'phone' => '01122233344', 'pain_area' => 'Post-Fracture Rehab', 'status' => 'pending'],
            ['name' => 'Mahmoud Nour', 'phone' => '01222333444', 'pain_area' => 'Sport Injury (Hamstring)', 'status' => 'pending'],
            ['name' => 'Soha Bakr', 'phone' => '01555444333', 'pain_area' => 'Lower Back Pain', 'status' => 'pending'],
            ['name' => 'Ibrahim Adel', 'phone' => '01099988877', 'pain_area' => 'Post-Stroke Rehab', 'status' => 'pending'],
            ['name' => 'Mariam Issa', 'phone' => '01188877766', 'pain_area' => 'Scoliosis checkup', 'status' => 'pending'],
            ['name' => 'Ziad Gamal', 'phone' => '01277766655', 'pain_area' => 'Trigger Finger', 'status' => 'pending'],
            ['name' => 'Nada Othman', 'phone' => '01566655544', 'pain_area' => 'Heel Pain', 'status' => 'pending'],
            ['name' => 'Bassem Maher', 'phone' => '01033322211', 'pain_area' => "Bell's Palsy", 'status' => 'pending'],
            ['name' => 'Rania Soliman', 'phone' => '01144455566', 'pain_area' => 'General Massage', 'status' => 'pending'],
        ];

        foreach ($reservations as $res) {
            Reservation::create($res);
        }

        // Add 10000 reservations to test performance and pagination
        Reservation::factory(200)->create();
        $this->call(ClinicalTemplateSeeder::class);
    }
    
}
