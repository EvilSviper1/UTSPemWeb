<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberNimTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_accepts_an_eleven_digit_nim(): void
    {
        $response = $this->post(route('members.store'), [
            'name' => 'Test Member',
            'nim' => '24010410010',
            'description' => 'Test description',
        ]);

        $response->assertRedirect(route('members.index'));
        $this->assertDatabaseHas('human', [
            'nim' => '24010410010',
            'nama' => 'Test Member',
        ]);
    }
}
