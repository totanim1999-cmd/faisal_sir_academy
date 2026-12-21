<?php

namespace App\Http\Controllers\Admin;

use App\Exports\StudentsExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');

        $students = User::withCount('enrollments')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('registration_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.students.index', [
            'title' => 'শিক্ষার্থীগণ',
            'students' => $students,
            'search' => $search,
        ]);
    }

    public function show(User $student): View
    {
        $student->load(['enrollments.course', 'orders' => fn ($q) => $q->latest()]);

        return view('admin.students.show', [
            'title' => $student->name,
            'student' => $student,
        ]);
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new StudentsExport($request->query('q')), 'students.xlsx');
    }

    public function exportPdf(Request $request): Response
    {
        $search = $request->query('q');

        $students = User::withCount('enrollments')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('registration_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return Pdf::loadView('admin.students.pdf', ['students' => $students])->download('students.pdf');
    }
}
