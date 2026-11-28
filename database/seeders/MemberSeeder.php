<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::firstOrCreate(
            ['nim' => 12115866],
            [
                'name' => 'rizki eka prasodjo',
                'description' => 'merupakan master dari uts ini dengan tugas membuat front-end dan aplikasi nya ke grup',
                'photo' => 'https://i.pravatar.cc/600?img=12',
            ]
        );

        Member::firstOrCreate(
            ['nim' => 12116018],
            [
                'name' => 'andi agus salim',
                'description' => 'merupakan anggota dari kelompok dan mempunyai tugas mengejakan back-end pada UTS ini',
                'photo' => 'https://i.pravatar.cc/600?img=11',
            ]
        );
    }
}
