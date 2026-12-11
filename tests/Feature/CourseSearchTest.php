<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_search_courses(): void
    {
        $this->getJson(route('courses.search'))->assertUnauthorized();
    }

    public function test_user_only_finds_their_own_matching_courses(): void
    {
        $user = User::factory()->create();
        $mine = Course::factory()->for($user)->create(['name' => 'Advanced Laravel']);
        Course::factory()->for($user)->create(['name' => 'Cooking']);
        Course::factory()->create(['name' => 'Laravel for Others']);

        $this->actingAs($user)->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $mine->id);
    }

    public function test_admin_finds_matching_courses_of_every_user(): void
    {
        Course::factory()->count(2)->create(['name' => 'Laravel']);
        Course::factory()->create(['name' => 'Cooking']);

        $this->actingAs(User::factory()->admin()->create())
            ->getJson(route('courses.search', ['search' => 'lara']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_wildcard_characters_are_matched_literally(): void
    {
        $user = User::factory()->create();
        Course::factory()->for($user)->create(['name' => 'Laravel']);

        $this->actingAs($user)->getJson(route('courses.search', ['search' => '%']))
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_search_term_must_be_a_string(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson(route('courses.search', ['search' => ['laravel']]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('search');
    }
}
