<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::query()->delete();

        Member::insert([
            [
                'name' => 'rizki eka prasodjo',
                'nim' => '12.11.5866',
                'description' => 'merupakan master dari uts ini dengan tugas membuat front-end dan aplikasi nya ke grup',
                'photo' => 'https://i.pravatar.cc/600?img=12',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'andi agus salim',
                'nim' => '12.11.6018',
                'description' => 'merupakan anggota dari kelompok dan mempunyai tugas mengejakan back-end pada UTS ini',
                'photo' => 'https://i.pravatar.cc/600?img=11',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
