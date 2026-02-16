<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Debt;

class DebtFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_can_create_and_see_own_debt_in_index()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('debts.store'), [
            'vards' => 'Anna',
            'summa' => '10.50',
            'valuta' => 'EUR',
            'datums_lidz' => '2026-03-01',
            'apraksts' => 'test',
        ]);

        $response->assertRedirect(route('debts.index'));

        $this->assertDatabaseHas('debts', [
            'vards' => 'Anna',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get(route('debts.index'))
            ->assertSee('Anna')
            ->assertSee('10.5');
    }

    public function test_user_cannot_see_other_users_debt_in_index()
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        Debt::create([
            'user_id' => $owner->id,
            'vards' => 'OwnerDebt',
            'summa' => 5.00,
            'valuta' => 'EUR',
        ]);

        $this->actingAs($other)
            ->get(route('debts.index'))
            ->assertDontSee('OwnerDebt');
    }

    public function test_owner_can_view_edit_update_and_delete_their_debt()
    {
        $owner = User::factory()->create();

        $debt = Debt::create([
            'user_id' => $owner->id,
            'vards' => 'ToChange',
            'summa' => 5.00,
            'valuta' => 'EUR',
        ]);

        $this->actingAs($owner)
            ->get(route('debts.show', $debt))
            ->assertStatus(200)
            ->assertSee('ToChange');

        $this->actingAs($owner)
            ->get(route('debts.edit', $debt))
            ->assertStatus(200)
            ->assertSee('ToChange');

        $this->actingAs($owner)
            ->patch(route('debts.update', $debt), [
                'vards' => 'Changed',
                'summa' => '7.00',
                'valuta' => 'EUR',
                'datums_lidz' => null,
                'apraksts' => '',
            ])
            ->assertRedirect(route('debts.index'));

        $this->assertDatabaseHas('debts', [
            'id' => $debt->id,
            'vards' => 'Changed',
        ]);

        $this->actingAs($owner)
            ->delete(route('debts.destroy', $debt))
            ->assertRedirect(route('debts.index'));

        $this->assertDatabaseMissing('debts', ['id' => $debt->id]);
    }

    public function test_non_owner_cannot_view_edit_update_or_delete_other_users_debt()
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();

        $debt = Debt::create([
            'user_id' => $owner->id,
            'vards' => 'Secret',
            'summa' => 9.99,
            'valuta' => 'EUR',
        ]);

        $this->actingAs($attacker)->get(route('debts.show', $debt))->assertStatus(403);
        $this->actingAs($attacker)->get(route('debts.edit', $debt))->assertStatus(403);
        $this->actingAs($attacker)->patch(route('debts.update', $debt), [
            'vards' => 'Hacked',
            'summa' => '1.00',
            'valuta' => 'EUR',
            'datums_lidz' => null,
            'apraksts' => '',
        ])->assertStatus(403);
        $this->actingAs($attacker)->delete(route('debts.destroy', $debt))->assertStatus(403);
    }
}
