<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use App\Models\UmrahRegistration;
use Illuminate\Http\Request;

class UmrahController extends Controller
{
    public function index(Request $request)
    {
        $query = UmrahRegistration::query();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%")
                  ->orWhere('registration_code', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        if ($governorate = $request->input('governorate')) {
            if ($governorate !== 'all') {
                $query->where('governorate', $governorate);
            }
        }

        $registrations = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => UmrahRegistration::count(),
            'qualified' => UmrahRegistration::where('status', 'qualified')->count(),
            'winners' => UmrahRegistration::where('is_winner', true)->count(),
            'excluded' => UmrahRegistration::where('status', 'excluded')->count(),
            'with_passport' => UmrahRegistration::where('has_valid_passport', true)->count(),
        ];

        $isActive = PlatformSetting::get('umrah_raffle_active', '1') === '1';
        $governorates = UmrahRegistration::governorates();
        $winnersList = UmrahRegistration::where('is_winner', true)->orderByDesc('won_at')->get();

        return view('admin.umrah.index', compact(
            'registrations',
            'stats',
            'isActive',
            'governorates',
            'winnersList'
        ));
    }

    public function toggleActive()
    {
        $current = PlatformSetting::get('umrah_raffle_active', '1') === '1';
        $next = $current ? '0' : '1';
        PlatformSetting::set('umrah_raffle_active', $next, 'حالة التسجيل في قرعة عمرة رمضان', 'umrah');

        $message = $next === '1'
            ? 'تم فتح باب التسجيل في قرعة عمرة رمضان.'
            : 'تم إغلاق باب التسجيل في قرعة عمرة رمضان.';

        return redirect()->route('admin.umrah.index')->with('success', $message);
    }

    public function drawWinner(Request $request)
    {
        $candidate = UmrahRegistration::where('is_winner', false)
            ->whereIn('status', ['qualified', 'pending'])
            ->inRandomOrder()
            ->first();

        if (!$candidate) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يوجد مشاركون مؤهلون متاحون للسحب حالياً.',
                ], 404);
            }
            return redirect()->route('admin.umrah.index')->with('error', 'لا يوجد مشاركون مؤهلون متاحون للسحب حالياً.');
        }

        $candidate->update([
            'is_winner' => true,
            'status' => 'winner',
            'won_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم اختيار الفائز بالقرعة بنجاح!',
                'winner' => [
                    'id' => $candidate->id,
                    'registration_code' => $candidate->registration_code,
                    'full_name' => $candidate->full_name,
                    'phone' => $candidate->phone,
                    'governorate' => $candidate->governorate,
                ],
            ]);
        }

        return redirect()->route('admin.umrah.index')
            ->with('success', "مبارك! تم اختيار الفائز: {$candidate->full_name} ({$candidate->registration_code})")
            ->with('drawn_winner_id', $candidate->id);
    }

    public function updateStatus(Request $request, UmrahRegistration $registration)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:qualified,pending,winner,excluded'],
        ]);

        $isWinner = $validated['status'] === 'winner';

        $registration->update([
            'status' => $validated['status'],
            'is_winner' => $isWinner,
            'won_at' => $isWinner ? ($registration->won_at ?? now()) : null,
        ]);

        return redirect()->back()->with('success', "تم تحديث حالة المتقدم ({$registration->full_name}) بنجاح.");
    }

    public function destroy(UmrahRegistration $registration)
    {
        $name = $registration->full_name;
        $registration->delete();

        return redirect()->route('admin.umrah.index')->with('success', "تم حذف تسجيل ({$name}) بنجاح.");
    }

    public function export(Request $request)
    {
        $query = UmrahRegistration::query();

        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $rows = $query->latest()->get();
        $filename = 'albrolosy-umrah-raffle-' . now()->format('Y-m-d_H-i') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel Arabic support
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'كود التسجيل',
                'الاسم الكامل',
                'رقم الهاتف',
                'الرقم القومي',
                'المحافظة',
                'المدينة',
                'السن',
                'النوع',
                'جواز سفر ساري',
                'الحالة',
                'فائز',
                'ملاحظات',
                'تاريخ التسجيل',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->registration_code,
                    $row->full_name,
                    $row->phone,
                    $row->national_id,
                    $row->governorate,
                    $row->city ?? '-',
                    $row->age ?? '-',
                    $row->gender === 'male' ? 'ذكر' : ($row->gender === 'female' ? 'أنثى' : '-'),
                    $row->has_valid_passport ? 'نعم' : 'لا',
                    $row->status_label,
                    $row->is_winner ? 'نعم' : 'لا',
                    $row->notes ?? '-',
                    $row->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
