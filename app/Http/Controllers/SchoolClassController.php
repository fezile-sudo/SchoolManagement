<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;

class SchoolClassController extends Controller
{
    // Retrieve all school classes
    public function index()
    {
        $classes = SchoolClass::all();

        return response()->json($classes, 200);
    }

    // Retrieve a specific school class
    public function show($id)
    {
        $schoolClass = SchoolClass::find($id);

        if (!$schoolClass) {
            return response()->json([
                'message' => 'School class not found'
            ], 404);
        }

        return response()->json($schoolClass, 200);
    }

    // Create a new school class
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'academic_year' => 'required|integer|min:2000|max:2100',
        ]);

        $schoolClass = SchoolClass::create($validated);

        return response()->json([
            'message' => 'School class created successfully',
            'school_class' => $schoolClass
        ], 201);
    }

    // Update an existing school class
public function update(Request $request, $id)
{
    // Find the school class
    $schoolClass = SchoolClass::find($id);

    // Check if school class exists
    if (!$schoolClass) {
        return response()->json([
            'message' => 'School class not found'
        ], 404);
    }

    // Validate incoming data
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'academic_year' => 'required|integer|min:2000|max:2100',
    ]);

    // Update the school class
    $schoolClass->update($validated);

    return response()->json([
        'message' => 'School class updated successfully',
        'school_class' => $schoolClass
    ], 200);
}

// Delete a school class
public function destroy($id)
{
    // Find the school class
    $schoolClass = SchoolClass::find($id);

    // Check if school class exists
    if (!$schoolClass) {
        return response()->json([
            'message' => 'School class not found'
        ], 404);
    }

    // Check if students are assigned to this class
    if ($schoolClass->students()->exists()) {
        return response()->json([
            'message' => 'Cannot delete school class because it has students assigned to it.'
        ], 422);
    }

    // Delete the school class
    $schoolClass->delete();

    return response()->json([
        'message' => 'School class deleted successfully'
    ], 200);
}

}