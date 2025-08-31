<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Token;
use App\Models\ElectionAdmin;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test election
        $superadmin = User::where('role', 'superadmin')->first();
        $admin = User::where('role', 'admin')->first();

        if (!$superadmin || !$admin) {
            $this->command->error('Please run UserSeeder first to create superadmin and admin users');
            return;
        }

        $election = Election::create([
            'name' => 'Pemilihan Ketua OSIS 2025',
            'description' => 'Pemilihan Ketua Organisasi Siswa Intra Sekolah periode 2025-2026',
            'start_date' => now(),
            'end_date' => now()->addDays(7),
            'max_candidates_per_vote' => 2,
            'status' => 'active',
            'created_by' => $superadmin->id,
        ]);

        // Assign admin to election
        ElectionAdmin::create([
            'user_id' => $admin->id,
            'election_id' => $election->id,
        ]);

        // Create candidates
        $candidates = [
            [
                'name' => 'Ahmad Budi Santoso',
                'description' => 'Visi: Menciptakan OSIS yang aktif dan kreatif. Misi: 1) Mengadakan program-program inovatif, 2) Meningkatkan komunikasi antar siswa, 3) Mengembangkan bakat dan minat siswa',
                'order_number' => 1,
            ],
            [
                'name' => 'Siti Fatimah Zahra',
                'description' => 'Visi: OSIS yang peduli lingkungan dan berprestasi. Misi: 1) Program Go Green di sekolah, 2) Meningkatkan prestasi akademik dan non-akademik, 3) Menciptakan lingkungan sekolah yang bersih',
                'order_number' => 2,
            ],
            [
                'name' => 'Muhammad Rizki Pratama',
                'description' => 'Visi: OSIS yang modern dan teknologi. Misi: 1) Digitalisasi sistem OSIS, 2) Program pembelajaran berbasis teknologi, 3) Meningkatkan skill digital siswa',
                'order_number' => 3,
            ],
        ];

        foreach ($candidates as $candidateData) {
            Candidate::create([
                'election_id' => $election->id,
                'name' => $candidateData['name'],
                'description' => $candidateData['description'],
                'order_number' => $candidateData['order_number'],
            ]);
        }

        // Create tokens
        $tokens = [];
        for ($i = 1; $i <= 50; $i++) {
            $tokens[] = [
                'election_id' => $election->id,
                'token_code' => 'TKN' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'is_used' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        Token::insert($tokens);

        $this->command->info('Test data created successfully!');
        $this->command->info('Election: ' . $election->name);
        $this->command->info('Candidates: ' . $election->candidates()->count());
        $this->command->info('Tokens: ' . $election->tokens()->count());
        $this->command->info('Admin email: ' . $admin->email);
        $this->command->info('Superadmin email: ' . $superadmin->email);
    }
}
