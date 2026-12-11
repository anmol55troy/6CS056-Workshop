<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StudentDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_load_student_data(): void
    {
        $this->getJson(route('students.data'))->assertUnauthorized();
    }

    public function test_student_page_does_not_contain_student_records(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())->get(route('students.index'))
            ->assertOk()
            ->assertViewMissing('students')
            ->assertDontSee($student->email);
    }

    public function test_students_are_paginated_ten_per_page(): void
    {
        $students = Student::factory()->count(11)->create();

        $this->actingAs(User::factory()->create());

        $this->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.id', $students->first()->id)
            ->assertJsonPath('current_page', 2);
    }

    public function test_page_beyond_the_last_returns_the_last_page(): void
    {
        Student::factory()->count(11)->create();

        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['page' => 99]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 2);
    }

    #[DataProvider('searchableFields')]
    public function test_students_can_be_searched_by_field(string $field, string $value, string $search): void
    {
        $match = Student::factory()->create([$field => $value]);
        Student::factory()->create(['name' => 'Other', 'email' => 'other@example.com', 'phone' => '111']);

        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['search' => $search]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.id', $match->id)
            ->assertJsonPath('last_page', 1);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function searchableFields(): array
    {
        return [
            'name' => ['name', 'Johnny Walker', 'john'],
            'email' => ['email', 'findme@example.com', 'findme'],
            'phone' => ['phone', '9800000000', '98000'],
        ];
    }

    public function test_search_without_matches_returns_one_empty_page(): void
    {
        Student::factory()->create(['name' => 'Alice']);

        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['search' => 'zzzz', 'page' => 3]))
            ->assertOk()
            ->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1]);
    }

    public function test_page_must_be_a_positive_integer(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['page' => 0]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('page');
    }

    public function test_deleting_a_student_flashes_a_success_message(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student deleted successfully.');

        $this->assertModelMissing($student);
    }
}
