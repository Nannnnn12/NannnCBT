<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudentAnswer;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Course $course)
    {
        $userId = Auth::id();
        $user = Auth::user();
        $passingGrade = 70; // misalnya 70%

        if ($user->hasRole('student')) {
            $courses = Course::whereHas('students', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->get();
        } elseif ($user->hasRole('teacher')) {
            $courses = Course::all();
        } else {
            $courses = collect(); // jika bukan student atau teacher
        }

        $allStudents = $courses->flatMap(function ($course) {
            return $course->students;
        })->unique('id');
        // Hitung jumlah course yang passed
        $passedCoursesCount = Course::whereHas('students', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->get()
            ->filter(function ($course) use ($userId, $passingGrade) {
                $totalQuestions = $course->questions()->count();
                if ($totalQuestions === 0)
                    return false;

                $correctAnswers = StudentAnswer::where('user_id', $userId)
                    ->whereIn('course_question_id', $course->questions->pluck('id'))
                    ->where('answer', 'correct') // sesuaikan dengan kolom kamu
                    ->count();

                $score = ($correctAnswers / $totalQuestions) * 100;

                return $score >= $passingGrade;
            })
            ->count();

        return view('dashboard', [
            'passedCoursesCount' => $passedCoursesCount,
            'courses' => $courses,
            'allStudents' => $allStudents,
        ]);
    }
}
