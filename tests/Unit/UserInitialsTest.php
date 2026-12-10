<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserInitialsTest extends TestCase
{
    public function test_it_returns_the_first_two_name_initials()
    {
        $user = new User(['name' => '  siti   nur halimah ']);

        $this->assertSame('SN', $user->initials);
    }

    public function test_it_returns_a_single_initial_for_a_single_word_name()
    {
        $user = new User(['name' => 'ayu']);

        $this->assertSame('A', $user->initials);
    }
}
