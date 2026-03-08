<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Branch;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Branches ─────────────────────────────────────────────────────────
        $palestine = Branch::create([
            'name'     => 'فلسطين - نابلس',
            'country'  => 'فلسطين',
            'flag'     => '🇵🇸',
            'currency' => 'ILS',
            'symbol'   => '₪',
        ]);

        $jordan = Branch::create([
            'name'     => 'الأردن - عمّان',
            'country'  => 'الأردن',
            'flag'     => '🇯🇴',
            'currency' => 'JOD',
            'symbol'   => 'د.أ',
        ]);

        // ── Users ─────────────────────────────────────────────────────────────
        User::create([
            'name'      => 'أحمد ناصر',
            'email'     => 'owner@swaybar.com',
            'password'  => Hash::make('Admin@2026!'),
            'role'      => 'owner',
            'branch_id' => null,
            'phone'     => '0599-100200',
            'avatar'    => 'أ',
        ]);

        $palManager = User::create([
            'name'      => ' ملاك ملحس',
            'email'     => 'palestine@swaybar.com',
            'password'  => Hash::make('Pal@2026!'),
            'role'      => 'manager',
            'branch_id' => $palestine->id,
            'phone'     => '0598-300400',
            'avatar'    => 'خ',
        ]);

        $jorManager = User::create([
            'name'      => ' ينال العاصي ',
            'email'     => 'jordan@swaybar.com',
            'password'  => Hash::make('Jor@2026!'),
            'role'      => 'manager',
            'branch_id' => $jordan->id,
            'phone'     => '0777-500600',
            'avatar'    => 'س',
        ]);

        // ── Update branch managers ────────────────────────────────────────────
        $palestine->update(['manager_id' => $palManager->id]);
        $jordan->update(['manager_id' => $jorManager->id]);
    }
}