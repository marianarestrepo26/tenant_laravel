<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TenantCreationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        if (!extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('SQLite extension is not loaded.');
        }
    }

    /**
     * Test successful tenant creation.
     */
    public function test_tenant_can_be_created_successfully(): void
    {
        $tenantId = 'testtenant';
        $email = $this->faker->email;

        $response = $this->post(route('tenants.store'), [
            'id' => $tenantId,
            'name' => $this->faker->company,
            'email' => $email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('tenants.create'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tenants', ['id' => $tenantId]);

        // Assert domain creation
        $tenant = Tenant::find($tenantId);
        $this->assertNotNull($tenant);
        $this->assertTrue($tenant->domains()->count() > 0);

        // Assert user creation inside the tenant context
        tenancy()->initialize($tenant);
        $this->assertDatabaseHas('users', ['email' => $email]);
        tenancy()->end();
    }

    /**
     * Test validation requires unique ID.
     */
    public function test_tenant_id_must_be_unique(): void
    {
        $tenantId = 'duplicate';
        Tenant::create(['id' => $tenantId]);

        $response = $this->post(route('tenants.store'), [
            'id' => $tenantId,
            'name' => 'Should Fail',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['id']);
    }

    /**
     * Test tenant admin login on tenant domain.
     */
    // This is tricky to test in Feature tests without full domain simulation, 
    // but we can check if the user exists and has the right password hash roughly.
}
