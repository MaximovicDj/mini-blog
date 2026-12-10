<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    #[TestWith(['GET', ''])]
    #[TestWith(['POST', ''])]
    #[TestWith(['GET', '/1'])]
    #[TestWith(['PATCH', '/1'])]
    #[TestWith(['DELETE', '/1'])]
    public function test_returns_401_for_guests(string $method, string $path): void
    {
        $this->json($method, '/api/backoffice/categories'.$path)->assertUnauthorized();
    }

    #[TestWith(['GET', ''])]
    #[TestWith(['POST', ''])]
    #[TestWith(['GET', '/1'])]
    #[TestWith(['PATCH', '/1'])]
    #[TestWith(['DELETE', '/1'])]
    public function test_returns_403_for_unverified_users(string $method, string $path): void
    {
        $this->actingAs(User::factory()->unverified()->create(), 'web');
        Category::factory()->create(['id' => 1]);

        $this->json($method, '/api/backoffice/categories'.$path)->assertForbidden();
    }

    public function test_lists_categories_from_newest_to_oldest_in_pages_of_ten(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $this->freezeTime();
        $oldest = Category::factory()->create(['created_at' => now()->subDays(2)]);
        Category::factory()->count(20)->create(['created_at' => now()->subDay()]);
        $newer = Category::factory()->create();
        $newest = Category::factory()->inactive()->create();

        $this->getJson('/api/backoffice/categories')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('data.0.id', $newest->id)
            ->assertJsonPath('data.1.id', $newer->id)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.last_page', 3)
            ->assertJsonPath('meta.total', 23);

        $this->getJson('/api/backoffice/categories?page=2')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.from', 11)
            ->assertJsonPath('meta.to', 20);

        $this->getJson('/api/backoffice/categories?page=3')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.current_page', 3)
            ->assertJsonPath('data.2.created_at', '2 days ago')
            ->assertJsonPath('data.2.id', $oldest->id)
            ->assertJsonPath('links.next', null);
    }

    #[TestWith(['?search=Laravel', ['Laravel Tips', 'Laravel News']])]
    #[TestWith(['?status=active', ['Laravel Tips', 'Travel']])]
    #[TestWith(['?status=inactive', ['Laravel News']])]
    #[TestWith(['?status=all', ['Laravel Tips', 'Laravel News', 'Travel']])]
    #[TestWith(['?search=Laravel&status=inactive', ['Laravel News']])]
    #[TestWith(['?search=Laravel&status=all', ['Laravel Tips', 'Laravel News']])]
    #[TestWith(['?search=&status=', ['Laravel Tips', 'Laravel News', 'Travel']])]
    #[TestWith(['?search=Missing', []])]
    #[TestWith(['?search=%27%20OR%201%3D1%20--', []])]
    public function test_filters_categories_by_name_and_status(string $query, array $names): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Category::factory()->create(['name' => 'Laravel Tips']);
        Category::factory()->inactive()->create(['name' => 'Laravel News']);
        Category::factory()->create(['name' => 'Travel']);

        $response = $this->getJson('/api/backoffice/categories'.$query)->assertOk();

        $this->assertEqualsCanonicalizing($names, array_column($response->json('data'), 'name'));
    }

    #[TestWith(['?search[]=Laravel', 'search'])]
    #[TestWith(['?status=unknown', 'status'])]
    #[TestWith(['?status=1', 'status'])]
    #[TestWith(['?status[]=active', 'status'])]
    public function test_returns_422_for_invalid_filters(string $query, string $field): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/backoffice/categories'.$query)
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);
    }

    public function test_creates_category_with_generated_slug_and_defaults(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->postJson('/api/backoffice/categories', ['name' => 'Web Development'])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Web Development')
            ->assertJsonPath('data.slug', 'web-development')
            ->assertJsonPath('data.description', null)
            ->assertJsonPath('data.is_active', true)
            ->assertJsonStructure(['data' => ['id', 'created_at', 'updated_at']]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Web Development',
            'slug' => 'web-development',
            'description' => null,
            'is_active' => true,
        ]);
    }

    public function test_creates_an_inactive_category_with_description(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->postJson('/api/backoffice/categories', [
            'name' => 'Travel',
            'description' => 'Travel guides.',
            'is_active' => false,
        ])->assertCreated()->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('categories', [
            'name' => 'Travel', 'description' => 'Travel guides.', 'is_active' => false,
        ]);
    }

    #[TestWith(['Web Development', 'Web-Development', 'web-development-2'])]
    #[TestWith(['!!!', '???', 'category-2'])]
    public function test_generates_unique_slugs_for_names_with_the_same_slug(string $firstName, string $secondName, string $slug): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Category::factory()->create(['name' => $firstName]);

        $this->postJson('/api/backoffice/categories', ['name' => $secondName])
            ->assertCreated()
            ->assertJsonPath('data.slug', $slug);

        $this->assertDatabaseHas('categories', ['name' => $secondName, 'slug' => $slug]);
    }

    #[TestWith(['POST', ['name' => ''], 'name'])]
    #[TestWith(['POST', ['name' => ['invalid']], 'name'])]
    #[TestWith(['POST', ['name' => 'Valid', 'description' => []], 'description'])]
    #[TestWith(['POST', ['name' => 'Valid', 'is_active' => 'active'], 'is_active'])]
    #[TestWith(['POST', ['name' => 'Valid', 'slug' => 'custom'], 'slug'])]
    #[TestWith(['PATCH', ['name' => ''], 'name'])]
    #[TestWith(['PATCH', ['description' => []], 'description'])]
    #[TestWith(['PATCH', ['is_active' => null], 'is_active'])]
    #[TestWith(['PATCH', ['slug' => 'custom'], 'slug'])]
    public function test_returns_422_without_changing_categories_for_invalid_payloads(string $method, array $payload, string $field): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $category = Category::factory()->create(['name' => 'Original']);
        $path = $method === 'PATCH' ? '/'.$category->id : '';

        $this->json($method, '/api/backoffice/categories'.$path, $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        $this->assertDatabaseCount('categories', 1);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Original', 'slug' => 'original']);
    }

    #[TestWith(['POST'])]
    #[TestWith(['PATCH'])]
    public function test_returns_422_for_duplicate_names(string $method): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Category::factory()->create(['name' => 'Existing']);
        $category = Category::factory()->create(['name' => 'Original']);
        $path = $method === 'PATCH' ? '/'.$category->id : '';

        $this->json($method, '/api/backoffice/categories'.$path, ['name' => 'Existing'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name' => 'The name has already been taken.']);

        $this->assertDatabaseCount('categories', 2);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Original']);
    }

    public function test_shows_a_category_through_the_resource(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $this->travelTo(now()->startOfSecond());
        $category = Category::factory()->inactive()->create([
            'name' => 'Travel',
            'description' => null,
            'created_at' => now()->subHour(),
        ]);

        $this->getJson('/api/backoffice/categories/'.$category->id)
            ->assertOk()
            ->assertExactJson(['data' => [
                'id' => $category->id,
                'name' => 'Travel',
                'slug' => 'travel',
                'description' => null,
                'is_active' => false,
                'created_at' => '1 hour ago',
                'updated_at' => now()->toISOString(),
            ]]);
    }

    #[TestWith(['Original'])]
    #[TestWith(['Updated'])]
    public function test_updates_category_without_changing_its_slug(string $name): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $category = Category::factory()->create(['name' => 'Original']);

        $this->putJson('/api/backoffice/categories/'.$category->id, [
            'name' => $name, 'description' => null, 'is_active' => false,
        ])->assertOk()
            ->assertJsonPath('data.name', $name)
            ->assertJsonPath('data.slug', 'original')
            ->assertJsonPath('data.description', null)
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id, 'name' => $name, 'slug' => 'original', 'description' => null, 'is_active' => false,
        ]);
    }

    public function test_updates_status_without_requiring_a_name(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $category = Category::factory()->create(['name' => 'Original']);

        $this->patchJson('/api/backoffice/categories/'.$category->id, ['is_active' => false])
            ->assertOk()->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Original', 'is_active' => false]);
    }

    public function test_deletes_category(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $category = Category::factory()->create();

        $this->deleteJson('/api/backoffice/categories/'.$category->id)->assertNoContent();

        $this->assertModelMissing($category);
    }

    #[TestWith([true, false])]
    #[TestWith([false, true])]
    public function test_toggles_category_status(bool $initialStatus, bool $expectedStatus): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        $category = Category::factory()->create(['name' => 'Travel', 'is_active' => $initialStatus]);

        $this->patchJson('/api/backoffice/categories/'.$category->id.'/toggle-status')
            ->assertOk()
            ->assertJsonPath('data.id', $category->id)
            ->assertJsonPath('data.name', 'Travel')
            ->assertJsonPath('data.slug', 'travel')
            ->assertJsonPath('data.is_active', $expectedStatus);

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'is_active' => $expectedStatus]);
    }

    public function test_toggle_status_returns_401_for_guests(): void
    {
        $category = Category::factory()->create();

        $this->patchJson('/api/backoffice/categories/'.$category->id.'/toggle-status')->assertUnauthorized();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'is_active' => true]);
    }

    public function test_toggle_status_returns_403_for_unverified_users(): void
    {
        $this->actingAs(User::factory()->unverified()->create(), 'web');
        $category = Category::factory()->create();

        $this->patchJson('/api/backoffice/categories/'.$category->id.'/toggle-status')->assertForbidden();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'is_active' => true]);
    }

    public function test_toggle_status_returns_404_for_a_missing_category(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->patchJson('/api/backoffice/categories/999/toggle-status')->assertNotFound();
    }

    #[TestWith(['GET'])]
    #[TestWith(['PATCH'])]
    #[TestWith(['DELETE'])]
    public function test_returns_404_for_a_missing_category(string $method): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->json($method, '/api/backoffice/categories/999')->assertNotFound();
    }

    public function test_seeds_twenty_categories_with_slugs_without_duplicates_on_rerun(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->seed(CategorySeeder::class);

        $this->assertDatabaseCount('categories', 20);
        $this->assertDatabaseHas('categories', ['name' => 'Technology', 'slug' => 'technology', 'is_active' => true]);
        $this->assertDatabaseHas('categories', ['name' => 'Gaming', 'slug' => 'gaming', 'is_active' => false]);
    }
}
