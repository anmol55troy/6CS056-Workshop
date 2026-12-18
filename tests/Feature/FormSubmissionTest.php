<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_course_shows_messages_and_keeps_old_input(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('courses.create'))
            ->followingRedirects()
            ->post(route('courses.store'), ['name' => 'Kept Name', 'duration' => 0, 'difficulty' => 'Hard'])
            ->assertOk()
            ->assertSee('value="Kept Name"', false)
            ->assertSee('<option value="Hard" selected>Hard</option>', false)
            ->assertSee('id="duration-error"', false)
            ->assertSee('id="fee-error"', false)
            ->assertDontSee('id="name-error"', false);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_valid_course_is_created_and_shows_the_alert(): void
    {
        $this->actingAs(User::factory()->create())
            ->followingRedirects()
            ->post(route('courses.store'), [
                'name' => 'Laravel Basics',
                'description' => 'An introduction to Laravel.',
                'duration' => 8,
                'fee' => 500,
                'difficulty' => 'Easy',
                'is_active' => 1,
            ])
            ->assertOk()
            ->assertSee('Course created successfully.');

        $this->assertDatabaseHas('courses', ['name' => 'Laravel Basics']);
    }

    public function test_course_edit_form_shows_saved_values(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->for($user)->create(['difficulty' => 'Medium']);

        $this->actingAs($user)
            ->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('value="'.e($course->name).'"', false)
            ->assertSee('<option value="Medium" selected>Medium</option>', false);
    }

    public function test_invalid_student_shows_messages_and_keeps_old_input(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('students.create'))
            ->followingRedirects()
            ->post(route('students.store'), ['name' => 'Kept Name', 'email' => 'not-an-email'])
            ->assertOk()
            ->assertSee('value="Kept Name"', false)
            ->assertSee('id="email-error"', false)
            ->assertSee('id="address-error"', false);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_valid_student_update_is_saved(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())
            ->followingRedirects()
            ->put(route('students.update', $student), [
                'name' => 'Updated Name',
                'email' => $student->email,
                'phone' => '9800000000',
                'address' => 'Kathmandu',
                'date_of_birth' => '2000-01-01',
            ])
            ->assertOk()
            ->assertSee('Student updated successfully.');

        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Updated Name']);
    }
}
