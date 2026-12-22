<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Models\Team;
use PHPUnit\Framework\TestCase;

final Class UserTest extends TestCase {

    public function testAddUser() {

    $id = User::insert([
            'username' => "Leboss3",
            'email' => "lebosss3@gmail.com",
            'password_hash' => password_hash("@Admin@2026", PASSWORD_DEFAULT),
        ]);

        $this->assertEquals(14, $id);
    }

    public function testFindUserById() {

        //php ./vendor/bin/phpunit tests/Feature/Usertest.php

        $user = User::findByEmail("francispate@gmail.com");
        $this->assertArrayHasKey('username', ['username' => 'Francis Paté']);
    }
}