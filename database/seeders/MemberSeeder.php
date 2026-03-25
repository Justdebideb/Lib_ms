<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create specific members with user accounts
        $member1User = User::factory()->create([
            'name' => 'Dave Lanzaderas',
            'email' => 'dave@gmail.com',
        ]);

        Member::create([
            'user_id' => $member1User->id,
            'name' => 'Dave Lanzaderas',
            'email' => 'dave@gmail.com',
            'phone' => '09171234567',
            'address' => '123 Main St, Manila, Philippines',
            'member_id' => 'M' . str_pad(1, 6, '0', STR_PAD_LEFT),
            'membership_date' => now()->subMonths(6),
            'status' => 'active',
        ]);

        $member2User = User::factory()->create([
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
        ]);

        Member::create([
            'user_id' => $member2User->id,
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '09179876543',
            'address' => '456 Oak Ave, Quezon City, Philippines',
            'member_id' => 'M' . str_pad(2, 6, '0', STR_PAD_LEFT),
            'membership_date' => now()->subMonths(3),
            'status' => 'active',
        ]);

        $member3User = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
        ]);

        Member::create([
            'user_id' => $member3User->id,
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '09221234567',
            'address' => '789 Pine Rd, Makati, Philippines',
            'member_id' => 'M' . str_pad(3, 6, '0', STR_PAD_LEFT),
            'membership_date' => now()->subMonths(12),
            'status' => 'active',
        ]);

        // Create additional members without user accounts
        for ($i = 4; $i <= 10; $i++) {
            Member::create([
                'user_id' => null,
                'name' => 'Member ' . $i,
                'email' => 'member' . $i . '@example.com',
                'phone' => '09' . rand(10000000, 99999999),
                'address' => 'Address ' . $i . ', Philippines',
                'member_id' => 'M' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'membership_date' => now()->subMonths(rand(1, 24)),
                'status' => 'active',
            ]);
        }
    }
}
