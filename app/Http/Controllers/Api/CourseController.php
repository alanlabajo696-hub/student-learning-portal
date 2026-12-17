<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    private function getStudent(Request $request): Student
    {
        return Student::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['name' => $request->user()->name]
        );
    }

    public function index(Request $request)
    {
        $student = $this->getStudent($request);

        $courses = Course::withCount('students')
            ->withExists([
                'students as is_enrolled' => fn ($query) =>
                    $query->where('students.id', $student->id)
            ])
            ->orderBy('title')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Courses retrieved successfully.',
            'data' => CourseResource::collection($courses),
        ]);
    }

    public function myCourses(Request $request)
    {
        $student = $this->getStudent($request);

        $courses = $student->courses()
            ->withCount('students')
            ->orderBy('title')
            ->get();

        $courses->each(function ($course) {
            $course->setAttribute('is_enrolled', true);
        });

        return response()->json([
            'success' => true,
            'message' => 'Enrolled courses retrieved successfully.',
            'data' => CourseResource::collection($courses),
        ]);
    }

    public function show(Request $request, Course $course)
    {
        $student = $this->getStudent($request);

        $course->loadCount('students');

        $course->setAttribute(
            'is_enrolled',
            $course->students()->where('students.id', $student->id)->exists()
        );

        return response()->json([
            'success' => true,
            'message' => 'Course retrieved successfully.',
            'data' => new CourseResource($course),
        ]);
    }

    public function enroll(Request $request, Course $course)
    {
        $student = $this->getStudent($request);

        $student->courses()->syncWithoutDetaching([$course->id]);

        $course->loadCount('students');
        $course->setAttribute('is_enrolled', true);

        return response()->json([
            'success' => true,
            'message' => 'Successfully enrolled in course.',
            'data' => new CourseResource($course),
        ]);
    }

    public function unenroll(Request $request, Course $course)
    {
        $student = $this->getStudent($request);

        $student->courses()->detach($course->id);

        return response()->json([
            'success' => true,
            'message' => 'Successfully unenrolled from course.',
        ]);
    }
}
