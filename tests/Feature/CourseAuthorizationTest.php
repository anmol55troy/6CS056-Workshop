<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function coursePayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laravel Basics',
            'description' => 'Intro course',
            'duration' => 8,
            'fee' => 250,
            'difficulty' => 'Easy',
        ], $overrides);
    }

    public function test_new_registrations_get_user_role_and_cannot_choose_admin(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'secret-pass',
            'password_confirmation' => 'secret-pass',
            'role' => 'admin',
        ]);

        $this->assertSame('user', User::where('email', 'sneaky@example.com')->firstOrFail()->role);
    }

    public function test_admin_seeder_creates_a_single_admin_with_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame(1, User::where('email', 'admin@example.com')->count());
        $this->assertSame('admin', $admin->role);
        $this->assertNotSame('Admin@123', $admin->password);
        $this->assertTrue(password_verify('Admin@123', $admin->password));
    }

    public function test_guests_cannot_access_courses_or_students(): void
    {
        $course = Course::factory()->create();

        foreach ([
            route('courses.index'),
            route('courses.create'),
            route('courses.show', $course),
            route('courses.edit', $course),
            route('students.index'),
            route('students.create'),
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_course_is_owned_by_authenticated_user_and_user_id_is_not_trusted(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)
            ->post(route('courses.store'), $this->coursePayload(['user_id' => $other->id]))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', ['name' => 'Laravel Basics', 'user_id' => $user->id]);
        $this->assertDatabaseMissing('courses', ['user_id' => $other->id]);
    }

    public function test_user_only_sees_their_own_courses_in_the_list(): void
    {
        $user = User::factory()->create();
        Course::factory()->for($user)->create(['name' => 'Mine']);
        Course::factory()->create(['name' => 'Theirs']);

        $this->actingAs($user)->get(route('courses.index'))
            ->assertSee('Mine')
            ->assertDontSee('Theirs');
    }

    public function test_admin_sees_every_course_in_the_list(): void
    {
        Course::factory()->create(['name' => 'First Owner Course']);
        Course::factory()->create(['name' => 'Second Owner Course']);

        $this->actingAs(User::factory()->admin()->create())->get(route('courses.index'))
            ->assertSee('First Owner Course')
            ->assertSee('Second Owner Course');
    }

    public function test_user_cannot_view_edit_update_or_delete_another_users_course(): void
    {
        $course = Course::factory()->create();
        $intruder = User::factory()->create();

        $this->actingAs($intruder);
        $this->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->coursePayload())->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => $course->name]);
    }

    public function test_owner_can_manage_their_own_course(): void
    {
        $owner = User::factory()->create();
        $course = Course::factory()->for($owner)->create();

        $this->actingAs($owner);
        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->coursePayload(['name' => 'Renamed']))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Renamed']);
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_can_manage_any_course(): void
    {
        $course = Course::factory()->create();

        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->coursePayload(['name' => 'Admin Edit']))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Admin Edit']);
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_students_are_shared_between_all_users(): void
    {
        $this->actingAs(User::factory()->create())->get(route('students.index'))->assertOk();
    }
}
