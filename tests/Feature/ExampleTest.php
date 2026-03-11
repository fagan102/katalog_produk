<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Guests should be redirected to the login page from the root route.
     */
    public function test_guest_is_redirected_to_login_from_root_route(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    /**
     * Authenticated users should be redirected to the produk index from the root route.
     */
    public function test_authenticated_user_is_redirected_to_produk_from_root_route(): void
    {
        $user = User::factory()->make();

        $response = $this->actingAs($user)->get('/');

        $response->assertRedirect(route('produk.index'));
    }
}
