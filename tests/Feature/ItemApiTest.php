<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $admin;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()->create([
            'name' => 'Electronics'
        ]);

        $this->user = User::factory()->create([
            'role' => 'user'
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin'
        ]);
    }

    public function test_guest_cannot_access_items(): void
    {
        $this->getJson('/api/v1/items')
            ->assertStatus(401);
    }

    public function test_user_can_list_items(): void
    {
        $token = $this->user->createToken('api-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/items')
            ->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'message'
            ]);
    }

    public function test_user_cannot_delete_item(): void
    {
        $item = Item::factory()->create([
            'category_id' => $this->category->id
        ]);

        $token = $this->user->createToken('api-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/items/' . $item->id)
            ->assertStatus(403);
    }

    public function test_admin_can_delete_item(): void
    {
        $item = Item::factory()->create([
            'category_id' => $this->category->id
        ]);

        $token = $this->admin->createToken('api-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/v1/items/' . $item->id)
            ->assertStatus(204);
    }
}   