<?php

namespace Tests\Unit;

use App\Models\Debt;
use App\Models\User;
use App\Policies\DebtPolicy;
use PHPUnit\Framework\TestCase;

class DebtPolicyTest extends TestCase
{
    public function test_owner_can_view_update_delete()
    {
        $user = new User();
        $user->id = 1;

        $debt = new Debt();
        $debt->user_id = 1;

        $policy = new DebtPolicy();

        $this->assertTrue($policy->view($user, $debt));
        $this->assertTrue($policy->update($user, $debt));
        $this->assertTrue($policy->delete($user, $debt));
    }

    public function test_non_owner_cannot_view_update_delete()
    {
        $user = new User(['id' => 1]);
        $debt = new Debt(['user_id' => 2]);

        $policy = new DebtPolicy();

        $this->assertFalse($policy->view($user, $debt));
        $this->assertFalse($policy->update($user, $debt));
        $this->assertFalse($policy->delete($user, $debt));
    }
}
