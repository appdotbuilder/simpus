<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Guest;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create([
            'name' => 'Admin',
            'description' => 'Administrator',
            'permissions' => ['dashboard.view']
        ]);
    }

    public function test_library_dashboard_displays_correctly_for_authenticated_user(): void
    {
        $user = User::factory()->create(['role_id' => 1]);
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->component('library-dashboard')
                ->has('stats')
                ->has('recent_borrowings')
                ->has('recent_guests')
        );
    }

    public function test_library_dashboard_shows_correct_statistics(): void
    {
        $user = User::factory()->create(['role_id' => 1]);
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => 
            $page->has('stats')
                ->has('recent_borrowings')
                ->has('recent_guests')
        );
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        
        $response->assertRedirect('/login');
    }
}