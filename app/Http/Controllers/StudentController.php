<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Resources\StudentResource;
use App\Models\SchoolClass;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;

class StudentController extends Controller
{

// Retrieve all students with their school classes

public function index(Request $request)
{
    $validated = $request->validate([
        'per_page' => 'sometimes|integer|min:1|max:50',
        'search' => 'sometimes|string|max:255',
        'school_class_id' => 'sometimes|integer|exists:school_classes,id',
        'sort_by' => 'sometimes|string|max:255',
        'sort_direction' => 'sometimes|in:asc,desc',
    ]);

    $perPage = $validated['per_page'] ?? 10;

    $search = $validated['search'] ?? null;

    $schoolClassId = $validated['school_class_id'] ?? null;

    $sortBy = $validated['sort_by'] ?? 'id';

    $sortDirection = $validated['sort_direction'] ?? 'asc';

    $allowedSortColumns = [
        'first_name',
        'last_name',
        'date_of_birth',
    ];

    if (!in_array($sortBy, $allowedSortColumns, true)) {
        $sortBy = 'id';
    }

    $query = Student::with('schoolClass');

    $query->when($schoolClassId, function ($query) use ($schoolClassId) {
        $query->where('school_class_id', $schoolClassId);
    });

    $query->when($search, function ($query) use ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('first_name', 'LIKE', "%{$search}%")
              ->orWhere('last_name', 'LIKE', "%{$search}%");
        });
    });

    $query->orderBy($sortBy, $sortDirection);

    $students = $query->paginate($perPage)->withQueryString();

    return StudentResource::collection($students);
}




// Retrieve a specific student with their school class
public function show(Student $student)
{
    $student->load('schoolClass');

    return new StudentResource($student);
}

public function showByEmail(Student $studentByEmail)
{
    $studentByEmail->load('schoolClass');

    return new StudentResource($studentByEmail);
}

    // Create a new student
    
public function store(StoreStudentRequest $request)
{
    // Retrieve only validated data
    $validated = $request->validated();

    // Create the student
    $student = Student::create($validated);

    // Load the associated school class
    $student->load('schoolClass');

    return response()->json([
        'message' => 'Student created successfully',
        'student' => new StudentResource($student)
    ], 201);
}




public function update(UpdateStudentRequest $request, Student $student)
{
    // Retrieve validated data
    $validated = $request->validated();

    // Update the student
    $student->update($validated);

    // Load the associated school class
    $student->load('schoolClass');

    return response()->json([
        'message' => 'Student updated successfully',
        'student' => new StudentResource($student)
    ], 200);
}





public function destroy(Student $student)
{
    // Delete the student
    $student->delete();

    return response()->json([
        'message' => 'Student deleted successfully'
    ], 200);
}

public function classStudents(SchoolClass $schoolClass)
{
    $students = $schoolClass->students()
        ->with('schoolClass')
        ->paginate(10);

    return StudentResource::collection($students);
}



}

