<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use App\Models\TopAchieverEmployee;
use App\Models\TopAchieverVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class TopAchieverController extends Controller
{
    public function index(Request $request): View
    {
        $departmentsMeta = TopAchieverEmployee::departmentsMeta();
        $selectedDepartment = $request->get('department', 'all');
        $search = trim((string) $request->get('search', ''));

        $query = TopAchieverEmployee::query()->orderedForRanking();

        if ($selectedDepartment !== 'all' && isset($departmentsMeta[$selectedDepartment])) {
            $query->where('department', $selectedDepartment);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('job_title', 'like', "%{$search}%")
                  ->orWhere('branch', 'like', "%{$search}%");
            });
        }

        $employees = $query->paginate(30)->withQueryString();

        $votingActive = PlatformSetting::get('top_achievers_voting_active', '1') === '1';
        $totalEmployees = TopAchieverEmployee::count();
        $totalVotes = (int) TopAchieverEmployee::sum('votes_count');

        return view('admin.top-achievers.index', compact(
            'employees',
            'departmentsMeta',
            'selectedDepartment',
            'search',
            'votingActive',
            'totalEmployees',
            'totalVotes'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:100'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'branch' => ['nullable', 'string', 'max:100'],
            'manual_rank' => ['nullable', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = $this->handlePhotoUpload($request);

        TopAchieverEmployee::create([
            'name' => $validated['name'],
            'department' => $validated['department'],
            'job_title' => $validated['job_title'] ?? null,
            'branch' => $validated['branch'] ?? null,
            'manual_rank' => $validated['manual_rank'] ?? null,
            'photo_path' => $photoPath,
            'is_active' => true,
        ]);

        return back()->with('success', 'تم إضافة الموظف بنجاح.');
    }

    public function update(Request $request, TopAchieverEmployee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:100'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'branch' => ['nullable', 'string', 'max:100'],
            'manual_rank' => ['nullable', 'integer', 'min:1', 'max:5'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = [
            'name' => $validated['name'],
            'department' => $validated['department'],
            'job_title' => $validated['job_title'] ?? null,
            'branch' => $validated['branch'] ?? null,
            'manual_rank' => $validated['manual_rank'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('photo')) {
            if ($employee->photo_path && File::exists(public_path($employee->photo_path))) {
                File::delete(public_path($employee->photo_path));
            }
            $data['photo_path'] = $this->handlePhotoUpload($request);
        }

        $employee->update($data);

        return back()->with('success', 'تم تحديث بيانات الموظف بنجاح.');
    }

    public function destroy(TopAchieverEmployee $employee): RedirectResponse
    {
        if ($employee->photo_path && File::exists(public_path($employee->photo_path))) {
            File::delete(public_path($employee->photo_path));
        }

        $employee->delete();

        return back()->with('success', 'تم حذف الموظف بنجاح.');
    }

    public function toggleVoting(): RedirectResponse
    {
        $current = PlatformSetting::get('top_achievers_voting_active', '1') === '1';
        PlatformSetting::set('top_achievers_voting_active', $current ? '0' : '1', 'تفعيل التصويت لـ Top Achievers', 'top_achievers');

        return back()->with('success', $current ? 'تم إغلاق التصويت.' : 'تم فتح التصويت.');
    }

    public function resetVotes(): RedirectResponse
    {
        DB::transaction(function () {
            TopAchieverVote::query()->delete();
            TopAchieverEmployee::query()->update(['votes_count' => 0]);
        });

        return back()->with('success', 'تم تصفير جميع الأصوات بنجاح.');
    }

    private function handlePhotoUpload(Request $request): ?string
    {
        if (!$request->hasFile('photo')) {
            return null;
        }

        $dir = public_path('uploads/top-achievers');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $file = $request->file('photo');
        $filename = uniqid('emp_', true) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/top-achievers/' . $filename;
    }
}
