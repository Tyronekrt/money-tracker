<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MoneyTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_wallet_transaction_flow()
    {
        $createUser = $this->postJson('/api/users', [
            'name' => 'Tester',
            'email' => 'tester@example.com',
        ]);

        $createUser->assertStatus(201);
        $userId = $createUser->json('id');

        $createWallet = $this->postJson('/api/wallets', [
            'user_id' => $userId,
            'name' => 'Main',
        ]);

        $createWallet->assertStatus(201);
        $walletId = $createWallet->json('id');

        $this->postJson("/api/wallets/{$walletId}/transactions", [
            'type' => 'income',
            'amount' => 1000,
            'description' => 'Initial deposit',
        ])->assertStatus(201);

        $this->postJson("/api/wallets/{$walletId}/transactions", [
            'type' => 'expense',
            'amount' => 250,
            'description' => 'Office supplies',
        ])->assertStatus(201);

        $profile = $this->getJson("/api/users/{$userId}")
            ->assertStatus(200)
            ->json();

        $this->assertCount(1, $profile['wallets']);
        $this->assertEquals(750, $profile['wallets'][0]['balance']);
        $this->assertEquals(750, $profile['total_balance']);

        $wallet = $this->getJson("/api/wallets/{$walletId}")
            ->assertStatus(200)
            ->json();

        $this->assertEquals(750, $wallet['balance']);
        $this->assertCount(2, $wallet['transactions']);
    }
}
