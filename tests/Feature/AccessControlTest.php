<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create standard test users
        $this->manager = User::create([
            'name' => 'Manager User',
            'username' => 'manager_user',
            'email' => 'manager@test.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
            'status' => 'active',
        ]);

        $this->admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin_user',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    /**
     * Test guest redirection to login.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $protectedRoutes = [
            '/manager/dashboard',
            '/manager/pricing',
            '/manager/ingredients',
            '/manager/recipes',
            '/manager/notifications',
            '/manager/settings',
            '/manager/accounts',
            '/manager/simulation',
            '/admin/dashboard',
            '/admin/tables',
            '/admin/kds',
            '/admin/orders',
            '/admin/stock',
            '/admin/menus',
            '/admin/reports/sales',
        ];

        foreach ($protectedRoutes as $route) {
            $response = $this->get($route);
            $response->assertRedirect('/login');
        }
    }

    /**
     * Test manager access permission.
     */
    public function test_manager_access_permissions(): void
    {
        $this->actingAs($this->manager);

        // Accessible manager routes
        $managerRoutes = [
            '/manager/dashboard',
            '/manager/pricing',
            '/manager/ingredients',
            '/manager/recipes',
            '/manager/notifications',
            '/manager/settings',
            '/manager/accounts',
            '/manager/simulation',
            // Shared role:admin,manager route
            '/admin/menus',
            '/admin/reports/sales',
        ];

        foreach ($managerRoutes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }

        // Blocked admin routes (must return 403 Forbidden)
        $adminOnlyRoutes = [
            '/admin/dashboard',
            '/admin/tables',
            '/admin/kds',
            '/admin/orders',
            '/admin/stock',
        ];

        foreach ($adminOnlyRoutes as $route) {
            $response = $this->get($route);
            $response->assertStatus(403);
        }
    }

    /**
     * Test admin (cashier) access permission.
     */
    public function test_admin_access_permissions(): void
    {
        $this->actingAs($this->admin);

        // Accessible admin routes
        $adminRoutes = [
            '/admin/dashboard',
            '/admin/tables',
            '/admin/kds',
            '/admin/orders',
            '/admin/stock',
            // Shared role:admin,manager routes
            '/admin/menus',
            '/admin/reports/sales',
        ];

        foreach ($adminRoutes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }

        // Blocked manager routes (must return 403 Forbidden)
        $managerOnlyRoutes = [
            '/manager/dashboard',
            '/manager/pricing',
            '/manager/ingredients',
            '/manager/recipes',
            '/manager/notifications',
            '/manager/settings',
            '/manager/accounts',
            '/manager/simulation',
        ];

        foreach ($managerOnlyRoutes as $route) {
            $response = $this->get($route);
            $response->assertStatus(403);
        }
    }
}
