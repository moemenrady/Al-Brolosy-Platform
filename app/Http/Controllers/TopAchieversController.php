<?php

namespace App\Http\Controllers;

use App\Models\PlatformSetting;
use App\Models\TopAchieverEmployee;
use App\Models\TopAchieverVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TopAchieversController extends Controller
{
    private const COOKIE_NAME = 'albrolosy_ta_device';

    public function index(Request $request): View
    {
        $votingActive = PlatformSetting::get('top_achievers_voting_active', '1') === '1';
        $departmentsMeta = TopAchieverEmployee::departmentsMeta();

        $allEmployees = TopAchieverEmployee::active()
            ->orderedForRanking()
            ->get();

        $groupedEmployees = collect($departmentsMeta)
            ->mapWithKeys(function ($meta, $dept) use ($allEmployees) {
                $items = $allEmployees->where('department', $dept)->values();
                return [$dept => $items];
            })
            ->filter(fn ($items) => $items->isNotEmpty());

        // Identify any votes already cast by this device cookie
        $cookieToken = $request->cookie(self::COOKIE_NAME);
        $votedDepartments = [];
        if ($cookieToken) {
            $votedDepartments = TopAchieverVote::where('device_token', $cookieToken)
                ->pluck('employee_id', 'department')
                ->toArray();
        }

        $totalVotes = (int) $allEmployees->sum('votes_count');

        return view('top-achievers.index', [
            'votingActive' => $votingActive,
            'departmentsMeta' => $departmentsMeta,
            'groupedEmployees' => $groupedEmployees,
            'votedDepartments' => $votedDepartments,
            'totalEmployees' => $allEmployees->count(),
            'totalVotes' => $totalVotes,
        ]);
    }

    public function checkDevice(Request $request): JsonResponse
    {
        $token = $request->input('device_token') ?: $request->cookie(self::COOKIE_NAME);
        $fingerprint = $request->input('device_fingerprint');

        $votes = $this->findDeviceVotes($token, $fingerprint);

        return response()->json([
            'voted_departments' => $votes->pluck('employee_id', 'department'),
        ]);
    }

    public function vote(Request $request): JsonResponse
    {
        if (PlatformSetting::get('top_achievers_voting_active', '1') !== '1') {
            return response()->json([
                'success' => false,
                'message' => 'تم إغلاق التصويت حالياً.',
            ], 403);
        }

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:top_achiever_employees,id'],
            'device_token' => ['nullable', 'string', 'max:100'],
            'device_fingerprint' => ['nullable', 'string', 'max:128'],
        ]);

        $employee = TopAchieverEmployee::active()->findOrFail($validated['employee_id']);

        $token = $validated['device_token']
            ?: $request->cookie(self::COOKIE_NAME)
            ?: (string) Str::uuid();
        $fingerprint = $validated['device_fingerprint'] ?? null;

        // Enforce 1 vote per device per department
        $existingVote = TopAchieverVote::where('department', $employee->department)
            ->where(function ($q) use ($token, $fingerprint) {
                $q->where('device_token', $token);
                if ($fingerprint) {
                    $q->orWhere('device_fingerprint', $fingerprint);
                }
            })
            ->first();

        if ($existingVote) {
            return response()->json([
                'success' => false,
                'already_voted' => true,
                'department' => $employee->department,
                'voted_employee_id' => $existingVote->employee_id,
                'message' => 'لقد قمت بالتصويت بالفعل في هذا القسم من هذا الجهاز.',
            ], 409);
        }

        $updatedEmployee = DB::transaction(function () use ($employee, $token, $fingerprint, $request) {
            TopAchieverVote::create([
                'employee_id' => $employee->id,
                'department' => $employee->department,
                'device_token' => $token,
                'device_fingerprint' => $fingerprint,
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 500),
            ]);

            $employee->increment('votes_count');
            return $employee->fresh();
        });

        Cookie::queue(cookie(self::COOKIE_NAME, $token, 60 * 24 * 365));

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل صوتك بنجاح!',
            'device_token' => $token,
            'employee_id' => $updatedEmployee->id,
            'department' => $updatedEmployee->department,
            'votes_count' => $updatedEmployee->votes_count,
        ]);
    }

    private function findDeviceVotes(?string $token, ?string $fingerprint)
    {
        if (!$token && !$fingerprint) {
            return collect();
        }

        return TopAchieverVote::query()
            ->where(function ($q) use ($token, $fingerprint) {
                if ($token) {
                    $q->where('device_token', $token);
                }
                if ($fingerprint) {
                    $token
                        ? $q->orWhere('device_fingerprint', $fingerprint)
                        : $q->where('device_fingerprint', $fingerprint);
                }
            })
            ->get();
    }
}
