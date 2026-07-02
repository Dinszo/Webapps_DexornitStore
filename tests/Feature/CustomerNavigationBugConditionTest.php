<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Bug Condition Exploration Test for Customer Navigation Fix
 * 
 * **Validates: Requirements 2.1, 2.2, 2.3, 2.4**
 * 
 * CRITICAL: This test MUST FAIL on unfixed code - failure confirms the bug exists
 * 
 * This test encodes the EXPECTED behavior (correct navigation structure):
 * - Public catalog access at `/` for unauthenticated users
 * - Customer login redirects to `/` (not `/customer/catalog`)
 * - Customer dashboard accessible at `/customer/dashboard`
 * - Public category filtering works for unauthenticated users
 * - Old authenticated catalog routes are deprecated
 * 
 * When run on UNFIXED code, this test will FAIL with counterexamples:
 * - Homepage shows landing page without full catalog
 * - Customer login redirects to `/customer/catalog` instead of `/`
 * - Dashboard route returns 404 Not Found
 * - Catalog routes require authentication incorrectly
 */
class CustomerNavigationBugConditionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed test data
        $this->seedTestData();
    }

    /**
     * Seed minimal test data for navigation testing
     */
    private function seedTestData(): void
    {
        // Create a category
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
            'order' => 1,
        ]);

        // Create test products
        Product::create([
            'name' => 'Test Product 1',
            'short_description' => 'Test Description',
            'full_description' => 'Full test description for product 1',
            'emoji' => '🎮',
            'category_id' => $category->id,
            'status' => true,
        ]);

        Product::create([
            'name' => 'Test Product 2',
            'short_description' => 'Test Description 2',
            'full_description' => 'Full test description for product 2',
            'emoji' => '🎯',
            'category_id' => $category->id,
            'status' => true,
        ]);

        // Create a customer user for login testing
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);
    }

    /**
     * Test: Unauthenticated user can access public catalog at homepage
     * 
     * BUG CONDITION: When unauthenticated user visits `/`, catalog should be displayed
     * EXPECTED: Catalog with products is visible without authentication
     * UNFIXED CODE: Will show basic landing page without full catalog or require auth
     */
    public function test_unauthenticated_user_can_access_catalog_at_homepage(): void
    {
        // Act: Visit homepage as unauthenticated user
        $response = $this->get('/');

        // Assert: Response is successful
        $response->assertStatus(200);
        
        // Assert: Catalog is displayed with products
        // The view should contain product data accessible to unauthenticated users
        $response->assertViewIs('home');
        $response->assertViewHas('productsData');
        
        // Assert: Products are actually in the view data
        $productsData = $response->viewData('productsData');
        $this->assertNotEmpty($productsData, 
            'Expected catalog to display products on homepage, but products data is empty');
        $this->assertGreaterThanOrEqual(2, count($productsData),
            'Expected at least 2 products in catalog');
    }

    /**
     * Test: Customer login redirects to homepage (/) not /customer/catalog
     * 
     * BUG CONDITION: After successful login, customer should redirect to `/` (public homepage)
     * EXPECTED: Redirect to route('home') which is `/`
     * UNFIXED CODE: Will redirect to `/customer/catalog` (authenticated route)
     */
    public function test_customer_login_redirects_to_homepage(): void
    {
        // Arrange: Get the customer user
        $customer = User::where('email', 'customer@test.com')->first();

        // Act: Attempt to login
        $response = $this->post('/login', [
            'email' => 'customer@test.com',
            'password' => 'password',
        ]);

        // Assert: Redirect to homepage `/`
        $response->assertRedirect('/');
        
        // Follow redirect and verify we're at the homepage
        $followUpResponse = $this->get('/');
        $followUpResponse->assertStatus(200);
        $followUpResponse->assertViewIs('home');
        
        // Assert: User is authenticated
        $this->assertAuthenticatedAs($customer);
    }

    /**
     * Test: Authenticated customer can access dashboard at /customer/dashboard
     * 
     * BUG CONDITION: Customer should have access to dashboard at `/customer/dashboard`
     * EXPECTED: Dashboard view renders with sections for Orders, Profile, Notifications
     * UNFIXED CODE: Will return 404 - route doesn't exist
     */
    public function test_authenticated_customer_can_access_dashboard(): void
    {
        // Arrange: Login as customer
        $customer = User::where('email', 'customer@test.com')->first();
        $this->actingAs($customer);

        // Act: Visit customer dashboard
        $response = $this->get('/customer/dashboard');

        // Assert: Dashboard is accessible
        $response->assertStatus(200);
        
        // Assert: Dashboard view is rendered
        // Note: The view might not exist yet on unfixed code, causing failure
        $response->assertViewIs('customer.dashboard.index');
        
        // Assert: Dashboard has necessary data
        $response->assertViewHas(['orders', 'notificationsCount']);
    }

    /**
     * Test: Unauthenticated user can filter products by category publicly
     * 
     * BUG CONDITION: Category filtering should work for unauthenticated users
     * EXPECTED: `/category/{slug}` route displays filtered catalog without auth
     * UNFIXED CODE: Route might not exist or requires authentication
     */
    public function test_unauthenticated_user_can_filter_by_category(): void
    {
        // Act: Visit category filter route as guest
        $response = $this->get('/category/test-category');

        // Assert: Response is successful (route exists and is public)
        // UNFIXED CODE: May return 404 (route doesn't exist) or redirect to login
        $response->assertStatus(200);
        
        // Assert: Filtered catalog is displayed
        $response->assertViewIs('home');
        $response->assertViewHas('productsData');
        
        // Assert: Only products from selected category are shown
        $productsData = $response->viewData('productsData');
        $this->assertNotEmpty($productsData);
        
        // All products should be from the test-category
        foreach ($productsData as $product) {
            $this->assertEquals('test-category', $product['category'],
                'Expected all products to be from test-category');
        }
    }

    /**
     * Test: Old authenticated catalog route is deprecated
     * 
     * BUG CONDITION: Old `/customer/catalog` route should be deprecated or redirect to `/`
     * EXPECTED: Either 404 or redirect to homepage
     * UNFIXED CODE: Route exists and is protected by auth middleware
     */
    public function test_old_catalog_route_is_deprecated(): void
    {
        // Act: Try to visit old catalog route as guest
        $response = $this->get('/customer/catalog');

        // Assert: Should redirect to homepage or return 404 (after fix)
        // UNFIXED CODE: Will redirect to login page (showing route is protected by auth)
        
        // We expect one of these behaviors after fix:
        // 1. Redirect to `/` (public homepage)
        // 2. 404 Not Found (route removed)
        
        // Check if it redirects to homepage or is 404
        $isRedirectToHome = $response->status() === 302 && $response->headers->get('Location') === url('/');
        $is404 = $response->status() === 404;
        
        $this->assertTrue(
            $isRedirectToHome || $is404,
            'Expected old /customer/catalog route to either 404 or redirect to /, ' .
            'but got status ' . $response->status() . ' redirecting to: ' . $response->headers->get('Location')
        );
    }

    /**
     * Test: Admin login still redirects to admin dashboard (preservation)
     * 
     * PRESERVATION CHECK: Admin login behavior should remain unchanged
     * EXPECTED: Admin redirects to `/admin/dashboard`
     * This should work on both unfixed and fixed code
     */
    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        // Arrange: Create admin user
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Act: Login as admin
        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        // Assert: Redirect to admin dashboard
        $response->assertRedirect('/admin/dashboard');
        
        // Assert: User is authenticated
        $this->assertAuthenticatedAs($admin);
    }
}
