<?php

namespace Tests\Unit;

use App\Enums\Role;
use PHPUnit\Framework\TestCase;

class RoleTest extends TestCase
{
    public function test_only_admin_and_mod_are_staff(): void
    {
        $this->assertTrue(Role::Admin->isStaff());
        $this->assertTrue(Role::Mod->isStaff());
        $this->assertFalse(Role::User->isStaff());
    }

    public function test_labels_are_in_spanish(): void
    {
        $this->assertSame('Administrador', Role::Admin->label());
        $this->assertSame('Moderador', Role::Mod->label());
        $this->assertSame('Usuario', Role::User->label());
    }
}
