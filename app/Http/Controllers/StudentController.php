<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Resources\StudentResource;
use App\Models\SchoolClass;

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
public function show($id)
{
    $student = Student::with('schoolClass')->findOrFail($id);

    return new StudentResource($student);
}

    // Create a new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'date_of_birth' => 'required|date',
            'gender' => 'nullable|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            
        ],
        
        [
            'first_name.required' => 'Please enter the student\'s first name.',
            'last_name.required' => 'Please enter the student\'s last name.',
            'email.unique' => 'This email address is already registered.',
            'school_class_id.exists' => 'The selected school class does not exist.',
            'email.required' => 'Please enter an email address.',
            'email.email' => 'Please enter a valid email address.',
        ],
        [
        'school_class_id' => 'school class',
        'first_name' => 'first name',
        'last_name' => 'last name',
        'date_of_birth' => 'date of birth',
        'email' => 'student email address',
        ]
        );

        $student = Student::create($validated);

// Load the associated school class
        $student->load('schoolClass');

        return response()->json([
            'message' => 'Student created successfully',
            'student' => new StudentResource($student)
        ], 201);
    }



    
public function update(Request $request, $id)
{
    // Find the student
   $student = Student::findOrFail($id);

// Validate the incoming data
$validated = $request->validate(
    [
        'school_class_id' => 'required|exists:school_classes,id',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email,' . $id,
        'date_of_birth' => 'required|date',
        'gender' => 'nullable|string',
        'phone' => 'nullable|string',
        'address' => 'nullable|string',
    ],
    [
        'first_name.required' => 'Please enter the student\'s first name.',
        'last_name.required' => 'Please enter the student\'s last name.',
        'email.unique' => 'This email address is already registered.',
        'school_class_id.exists' => 'The selected school class does not exist.',
        'email.required' => 'Please enter an email address.',
        'email.email' => 'Please enter a valid email address.',
    ],
    [
        'school_class_id' => 'school class',
        'first_name' => 'first name',
        'last_name' => 'last name',
        'date_of_birth' => 'date of birth',
    ]
);

    

   // Update the student
    $student->update($validated);

    // Load the associated school class
    $student->load('schoolClass');

    // Return the updated student using StudentResource
    return response()->json([
        'message' => 'Student updated successfully',
        'student' => new StudentResource($student)
    ], 200);
}



public function destroy($id)
{
    $student = Student::findOrFail($id);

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

