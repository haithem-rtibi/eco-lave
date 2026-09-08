<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorySystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_category_creation_with_auto_slug_and_hierarchy(): void
    {
        $parent = Category::create([
            'name' => 'Streaming & VOD',
            'icon' => '🎬',
            'description' => 'Abonnements cinéma et séries',
            'is_active' => true,
        ]);

        $this->assertEquals('streaming-vod', $parent->slug);
        $this->assertTrue($parent->is_active);

        $child = Category::create([
            'parent_id' => $parent->id,
            'name' => 'Netflix Tunisie',
            'icon' => '🔴',
            'is_active' => true,
        ]);

        $this->assertEquals($parent->id, $child->parent_id);
        $this->assertEquals('Streaming & VOD', $child->parent->name);
        $this->assertCount(1, $parent->children);
    }

    public function test_product_belongs_to_category_and_subcategory(): void
    {
        $parent = Category::create([
            'name' => 'Gaming & Consoles',
            'slug' => 'gaming-consoles',
            'is_active' => true,
        ]);

        $child = Category::create([
            'parent_id' => $parent->id,
            'name' => 'PlayStation Plus',
            'slug' => 'ps-plus',
            'is_active' => true,
        ]);

        $product = Product::first();
        $product->update([
            'category_id' => $parent->id,
            'subcategory_id' => $child->id,
        ]);

        $this->assertEquals($parent->id, $product->fresh()->category->id);
        $this->assertEquals($child->id, $product->fresh()->subcategory->id);
    }

    public function test_categories_overview_page_loads_successfully(): void
    {
        Category::create([
            'name' => 'Abonnements IPTV',
            'icon' => '📺',
            'is_active' => true,
        ]);

        $response = $this->get(route('categories.index'));

        $response->assertSuccessful();
        $response->assertSee('Abonnements IPTV');
        $response->assertSee('📺');
        $response->assertSee('BreadcrumbList');
    }

    public function test_single_category_landing_page_renders_products_and_seo_schema(): void
    {
        $category = Category::create([
            'name' => 'Streaming HD',
            'slug' => 'streaming-hd',
            'icon' => '🎬',
            'seo_meta_title' => 'Meilleurs abonnements Streaming HD en Tunisie',
            'seo_meta_description' => 'Achetez vos comptes streaming pas cher en Tunisie.',
            'is_active' => true,
        ]);

        $product = Product::first();
        $product->update([
            'category_id' => $category->id,
        ]);

        $response = $this->get(route('category.show', 'streaming-hd'));

        $response->assertSuccessful();
        $response->assertSee('Streaming HD');
        $response->assertSee('Meilleurs abonnements Streaming HD en Tunisie');
        $response->assertSee($product->title);
        $response->assertSee('CollectionPage');
    }

    public function test_storefront_homepage_renders_category_filter_chips(): void
    {
        $category = Category::create([
            'name' => 'Musique & Audio',
            'slug' => 'musique-audio',
            'icon' => '🎧',
            'is_active' => true,
        ]);

        $response = $this->get(route('store.index'));

        $response->assertSuccessful();
        $response->assertSee('Musique & Audio');
        $response->assertSee('🎧');
    }

    public function test_sitemap_includes_categories(): void
    {
        $category = Category::create([
            'name' => 'Tech & Gadgets',
            'slug' => 'tech-gadgets',
            'is_active' => true,
        ]);

        $response = $this->get(route('sitemap'));

        $response->assertSuccessful();
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $response->assertSee('/categories');
        $response->assertSee('/c/tech-gadgets');
    }

    public function test_admin_can_access_filament_categories_resource(): void
    {
        $admin = User::first();

        $response = $this->actingAs($admin)->get('/admin/categories');

        $response->assertSuccessful();
        $response->assertSee('Catégories');
    }
}
