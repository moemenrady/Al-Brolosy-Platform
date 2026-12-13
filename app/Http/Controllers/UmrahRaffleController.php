<?php

namespace App\Http\Controllers;

use App\Models\PlatformSetting;
use App\Models\UmrahRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class UmrahRaffleController extends Controller
{
    public const COOKIE_NAME = 'albrolosy_umrah_device';

    public function index(Request $request)
    {
        $isActive = PlatformSetting::get('umrah_raffle_active', '1') === '1';
        $cookieToken = $request->cookie(self::COOKIE_NAME);

        $existingRegistration = null;
        if ($cookieToken) {
            $existingRegistration = UmrahRegistration::where('device_token', $cookieToken)->first();
        }

        $governorates = UmrahRegistration::governorates();
        $totalParticipants = UmrahRegistration::count();
        $winners = UmrahRegistration::where('is_winner', true)
            ->orderByDesc('won_at')
            ->get(['registration_code', 'full_name', 'governorate', 'won_at']);

        return view('umrah.index', compact(
            'isActive',
            'existingRegistration',
            'governorates',
            'totalParticipants',
            'winners'
        ));
    }

    public function checkDevice(Request $request)
    {
        $cookieToken = $request->cookie(self::COOKIE_NAME);
        $clientToken = $request->input('device_token');
        $fingerprint = $request->input('device_fingerprint');

        $existing = $this->findExistingByDevice($cookieToken, $clientToken, $fingerprint);

        if ($existing) {
            return response()->json([
                'registered' => true,
                'registration' => [
                    'registration_code' => $existing->registration_code,
                    'full_name' => $existing->full_name,
                    'governorate' => $existing->governorate,
                    'status_label' => $existing->status_label,
                    'created_at' => $existing->created_at?->format('Y-m-d H:i'),
                ],
            ]);
        }

        return response()->json(['registered' => false]);
    }

    public function store(Request $request)
    {
        if (PlatformSetting::get('umrah_raffle_active', '1') !== '1') {
            return $this->errorResponse($request, 'عذراً، باب التسجيل في قرعة عمرة رمضان مغلق حالياً.', 403);
        }

        // Normalize Arabic-Indic digits in phone & national_id
        $request->merge([
            'phone' => $this->normalizeDigits((string) $request->input('phone')),
            'national_id' => $this->normalizeDigits((string) $request->input('national_id')),
        ]);

        $cookieToken = $request->cookie(self::COOKIE_NAME);
        $clientToken = trim((string) $request->input('device_token'));
        $fingerprint = trim((string) $request->input('device_fingerprint'));

        // Multi-layer device lock check before validation
        $existingDevice = $this->findExistingByDevice($cookieToken, $clientToken, $fingerprint);
        if ($existingDevice) {
            return $this->errorResponse(
                $request,
                'عذراً، هذا الجهاز مسجل بالفعل في القرعة برقم طلب (' . $existingDevice->registration_code . '). لا يمكن التسجيل أكثر من مرة من نفس الجهاز.',
                422,
                ['existing_registration' => [
                    'registration_code' => $existingDevice->registration_code,
                    'full_name' => $existingDevice->full_name,
                    'governorate' => $existingDevice->governorate,
                    'created_at' => $existingDevice->created_at?->format('Y-m-d H:i'),
                ]]
            );
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:5', 'max:120'],
            'phone' => ['required', 'regex:/^(01[0125][0-9]{8}|\+?[0-9]{10,15})$/', 'unique:umrah_registrations,phone'],
            'national_id' => ['required', 'digits:14', 'unique:umrah_registrations,national_id'],
            'governorate' => ['required', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:100'],
            'age' => ['required', 'integer', 'min:18', 'max:95'],
            'gender' => ['required', 'in:male,female'],
            'has_valid_passport' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
            'agree_terms' => ['accepted'],
        ], [
            'full_name.required' => 'يرجى إدخال الاسم الكامل.',
            'full_name.min' => 'يرجى إدخال الاسم ثلاثياً على الأقل.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'phone.regex' => 'صيغة رقم الهاتف غير صحيحة (مثال: 01012345678).',
            'phone.unique' => 'رقم الهاتف هذا مسجل بالفعل في القرعة.',
            'national_id.required' => 'يرجى إدخال الرقم القومي المكون من 14 رقماً.',
            'national_id.digits' => 'يجب أن يتكون الرقم القومي من 14 رقماً صحيحاً.',
            'national_id.unique' => 'هذا الرقم القومي مسجل بالفعل في القرعة.',
            'governorate.required' => 'يرجى اختيار المحافظة.',
            'age.required' => 'يرجى إدخال السن.',
            'age.min' => 'يجب ألا يقل السن عن 18 عاماً.',
            'age.max' => 'يرجى إدخال سن صحيح.',
            'gender.required' => 'يرجى تحديد النوع.',
            'has_valid_passport.required' => 'يرجى تحديد حالة جواز السفر.',
            'agree_terms.accepted' => 'يجب الموافقة على شروط وأحكام القرعة.',
        ]);

        $finalToken = $cookieToken ?: ($clientToken ?: Str::uuid()->toString());

        $registration = UmrahRegistration::create([
            'registration_code' => UmrahRegistration::generateUniqueCode(),
            'full_name' => trim($validated['full_name']),
            'phone' => $validated['phone'],
            'national_id' => $validated['national_id'],
            'governorate' => $validated['governorate'],
            'city' => $validated['city'] ?? null,
            'age' => $validated['age'],
            'gender' => $validated['gender'],
            'has_valid_passport' => (bool) $validated['has_valid_passport'],
            'notes' => $validated['notes'] ?? null,
            'device_token' => $finalToken,
            'device_fingerprint' => $fingerprint ?: null,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'status' => 'qualified',
        ]);

        $cookie = Cookie::make(self::COOKIE_NAME, $finalToken, 60 * 24 * 365, '/', null, false, true, false, 'Lax');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تسجيلك بنجاح في قرعة عمرة رمضان المبارك برعاية شركة البرلسي.',
                'device_token' => $finalToken,
                'registration' => [
                    'registration_code' => $registration->registration_code,
                    'full_name' => $registration->full_name,
                    'governorate' => $registration->governorate,
                    'status_label' => $registration->status_label,
                    'created_at' => $registration->created_at?->format('Y-m-d H:i'),
                ],
            ])->withCookie($cookie);
        }

        return redirect()
            ->route('umrah.index')
            ->withCookie($cookie)
            ->with('success', 'تم تسجيلك بنجاح في قرعة عمرة رمضان المبارك برعاية شركة البرلسي!')
            ->with('registered_code', $registration->registration_code);
    }

    protected function findExistingByDevice(?string $cookieToken, ?string $clientToken, ?string $fingerprint): ?UmrahRegistration
    {
        $tokens = array_values(array_filter(array_unique([$cookieToken, $clientToken])));

        if (empty($tokens) && empty($fingerprint)) {
            return null;
        }

        return UmrahRegistration::where(function ($q) use ($tokens, $fingerprint) {
            if (!empty($tokens)) {
                $q->whereIn('device_token', $tokens);
            }
            if (!empty($fingerprint)) {
                $method = empty($tokens) ? 'where' : 'orWhere';
                $q->{$method}('device_fingerprint', $fingerprint);
            }
        })->first();
    }

    protected function normalizeDigits(string $value): string
    {
        $eastern = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩', '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $western = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        return preg_replace('/\s+/', '', str_replace($eastern, $western, trim($value)));
    }

    protected function errorResponse(Request $request, string $message, int $status = 422, array $extra = [])
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'success' => false,
                'message' => $message,
            ], $extra), $status);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }
}
