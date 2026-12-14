<?php

namespace Tests\Unit;

use App\Http\Services\StudentService;
use App\Models\Student;
use App\Repositories\Interfaces\StudentRepositoryInterface;
use Illuminate\Support\Collection;
use Mockery;
use Tests\TestCase;

class StudentServiceTest extends TestCase
{

    public function tearDownn(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_all_students_returns_collection()
    {
        $students = collect([
            (object)['id' => 1, 'given_name' => 'Juan'],
            (object)['id' => 2, 'given_name' => 'Ana'],
        ]);

        $repositoryMock = Mockery::mock(StudentRepositoryInterface::class);

        $repositoryMock->shouldReceive('all')
            ->once()
            ->andReturn($students);

        $service = new StudentService($repositoryMock);

        $result = $service->getAllStudents();

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(2, $result);
    }

    public function test_get_student_by_id_returns_student()
    {
        $student = new Student();

        $student->id = 1;
        $student->given_name = 'Juan';

        $repositoryMock = Mockery::mock(StudentRepositoryInterface::class);

        $repositoryMock->shouldReceive('find')
            ->with(1)
            ->once()
            ->andReturn($student);

        $service = new StudentService($repositoryMock);

        $result = $service->getStudentById(1);

        $this->assertInstanceOf(Student::class, $result);
        $this->assertEquals(1, $result->id);
    }

    public function test_create_student_returns_student()
    {
        $data = [
            'dni' => '87654321',
            'given_name' => 'María',
            'family_name' => 'Gómez',
            'email' => 'maria@example.com',
            'birthdate' => '1998-05-15',
            'state' => 'active',
        ];

        $student = new Student();
        $student->forceFill($data);

        $repositoryMock = Mockery::mock(StudentRepositoryInterface::class);

        $repositoryMock->shouldReceive('create')
            ->with($data)
            ->once()
            ->andReturn($student);

        $service = new StudentService($repositoryMock);

        $result = $service->createStudent($data);

        $this->assertInstanceOf(Student::class, $result);
        $this->assertEquals('María', $result->given_name);
    }

    public function test_update_student_updates_and_returns_student()
    {
        $studentId = 1;
        $data = ['given_name' => 'Updated Name'];

        $student = new Student();
        $student->id = $studentId;
        $student->given_name = 'Updated Name';

        $repositoryMock = Mockery::mock(StudentRepositoryInterface::class);

        $repositoryMock->shouldReceive('update')
            ->with($studentId, $data)
            ->once()
            ->andReturn($student);

        $service = new StudentService($repositoryMock);

        $result = $service->updateStudent($studentId, $data);

        $this->assertInstanceOf(Student::class, $result);
        $this->assertEquals('Updated Name', $result->given_name);
    }

    public function test_update_student_returns_null_when_not_found()
    {
        $id = 999;
        $data = ['state' => 'inactive'];

        $repositoryMock = Mockery::mock(StudentRepositoryInterface::class);

        $repositoryMock->shouldReceive('update')
            ->with($id, $data)
            ->once()
            ->andReturn(null);

        $service = new StudentService($repositoryMock);

        $result = $service->updateStudent($id, $data);

        $this->assertNull($result);
    }

    public function test_delete_student_returns_true()
    {
        $student = new Student();
        $student->id = 1;

        $repositoryMock = Mockery::mock(StudentRepositoryInterface::class);

        $repositoryMock->shouldReceive('delete')
            ->with($student)
            ->once()
            ->andReturn(true);

        $service = new StudentService($repositoryMock);

        $result = $service->deleteStudent($student);

        $this->assertTrue($result);
    }
}
