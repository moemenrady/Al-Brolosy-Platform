@extends('layouts.admin')

@section('content')
<div class="umrah-admin-wrapper">
    <!-- Page Header -->
    <div class="umrah-header">
        <div>
            <div class="umrah-breadcrumb">
                <i class="fa-solid fa-kaaba"></i>
                <span>المبادرات والفعاليات</span>
            </div>
            <h1 class="umrah-title">إدارة قرعة عمرة رمضان المبارك</h1>
            <p class="umrah-subtitle">متابعة المتقدمين، التحقق من البيانات، تصدير الكشوفات، وإجراء السحب العشوائي للفائزين.</p>
        </div>

        <div class="umrah-actions">
            <button type="button" onclick="copyUmrahLink()" class="btn-umrah btn-umrah-outline" title="نسخ رابط التسجيل للمستخدمين">
                <i class="fa-solid fa-link"></i>
                <span id="copyLinkText">نسخ رابط التسجيل</span>
            </button>

            <a href="{{ route('umrah.index') }}" target="_blank" class="btn-umrah btn-umrah-outline">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>معاينة صفحة القرعة</span>
            </a>

            <a href="{{ route('admin.umrah.export', request()->only('status')) }}" class="btn-umrah btn-umrah-outline">
                <i class="fa-solid fa-file-excel"></i>
                <span>تصدير CSV / Excel</span>
            </a>

            <form action="{{ route('admin.umrah.toggle-active') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-umrah {{ $isActive ? 'btn-umrah-danger-soft' : 'btn-umrah-success-soft' }}">
                    <i class="fa-solid {{ $isActive ? 'fa-lock' : 'fa-lock-open' }}"></i>
                    <span>{{ $isActive ? 'إغلاق التسجيل' : 'فتح التسجيل' }}</span>
                </button>
            </form>

            <form action="{{ route('admin.umrah.draw-winner') }}" method="POST" style="display:inline;"
                  onsubmit="return confirm('هل أنت متأكد من إجراء سحب عشوائي لاختيار فائز جديد من المؤهلين؟');">
                @csrf
                <button type="submit" class="btn-umrah btn-umrah-gold">
                    <i class="fa-solid fa-trophy"></i>
                    <span>سحب فائز عشوائي</span>
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="umrah-alert umrah-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="umrah-alert umrah-alert-danger">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="umrah-stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="color: var(--gold); background: rgba(215, 182, 74, 0.12);">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div class="stat-label">إجمالي المسجلين</div>
                <div class="stat-val">{{ number_format($stats['total']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: #38bdf8; background: rgba(56, 189, 248, 0.12);">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
                <div class="stat-label">المؤهلين للقرعة</div>
                <div class="stat-val">{{ number_format($stats['qualified']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: #4ade80; background: rgba(74, 222, 128, 0.12);">
                <i class="fa-solid fa-trophy"></i>
            </div>
            <div>
                <div class="stat-label">الفائزون بالعمرة</div>
                <div class="stat-val">{{ number_format($stats['winners']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: #c084fc; background: rgba(192, 132, 252, 0.12);">
                <i class="fa-solid fa-passport"></i>
            </div>
            <div>
                <div class="stat-label">لديهم جواز سفر ساري</div>
                <div class="stat-val">{{ number_format($stats['with_passport']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: {{ $isActive ? '#4ade80' : '#f87171' }}; background: {{ $isActive ? 'rgba(74,222,128,0.12)' : 'rgba(248,113,113,0.12)' }};">
                <i class="fa-solid {{ $isActive ? 'fa-circle-play' : 'fa-circle-pause' }}"></i>
            </div>
            <div>
                <div class="stat-label">حالة التسجيل</div>
                <div class="stat-val" style="font-size: 1.15rem; color: {{ $isActive ? '#4ade80' : '#f87171' }};">
                    {{ $isActive ? 'مفتوح حالياً' : 'مغلق' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Winners Highlight -->
    @if($winnersList->isNotEmpty())
        <div class="winners-panel">
            <div class="winners-panel-header">
                <i class="fa-solid fa-crown" style="color: var(--gold);"></i>
                <span>قائمة الفائزين في قرعة عمرة رمضان ({{ $winnersList->count() }})</span>
            </div>
            <div class="winners-chips">
                @foreach($winnersList as $winner)
                    <div class="winner-chip {{ session('drawn_winner_id') === $winner->id ? 'winner-chip-new' : '' }}">
                        <span class="winner-code">{{ $winner->registration_code }}</span>
                        <strong>{{ $winner->full_name }}</strong>
                        <span style="color: var(--text-muted); font-size: 0.85rem;">({{ $winner->phone }} — {{ $winner->governorate }})</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Filters -->
    <div class="umrah-card" style="margin-bottom: 1.25rem;">
        <form method="GET" action="{{ route('admin.umrah.index') }}" class="filters-grid">
            <div class="filter-item" style="flex: 2; min-width: 220px;">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control umrah-input"
                       placeholder="ابحث بالاسم، رقم الهاتف، الرقم القومي، أو كود التسجيل...">
            </div>

            <div class="filter-item">
                <select name="status" class="form-control umrah-input">
                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>كل الحالات</option>
                    @foreach(\App\Models\UmrahRegistration::statusLabels() as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <select name="governorate" class="form-control umrah-input">
                    <option value="all" {{ request('governorate', 'all') === 'all' ? 'selected' : '' }}>كل المحافظات</option>
                    @foreach($governorates as $gov)
                        <option value="{{ $gov }}" {{ request('governorate') === $gov ? 'selected' : '' }}>{{ $gov }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-umrah btn-umrah-gold">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>بحث</span>
                </button>
                @if(request()->hasAny(['q', 'status', 'governorate']))
                    <a href="{{ route('admin.umrah.index') }}" class="btn-umrah btn-umrah-outline">إعادة ضبط</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Registrations Table -->
    <div class="umrah-card" style="padding: 0; overflow: hidden;">
        <div class="table-responsive">
            <table class="umrah-table">
                <thead>
                    <tr>
                        <th>الكود</th>
                        <th>الاسم الكامل</th>
                        <th>الهاتف</th>
                        <th>الرقم القومي</th>
                        <th>المحافظة / المدينة</th>
                        <th>السن / النوع</th>
                        <th>جواز السفر</th>
                        <th>الحالة</th>
                        <th>تاريخ التسجيل</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $reg)
                        <tr class="{{ $reg->is_winner ? 'row-winner' : '' }}">
                            <td>
                                <span class="code-badge">{{ $reg->registration_code }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 700;">{{ $reg->full_name }}</div>
                                @if($reg->notes)
                                    <small style="color: var(--text-muted); display: block; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $reg->notes }}">
                                        <i class="fa-regular fa-note-sticky"></i> {{ $reg->notes }}
                                    </small>
                                @endif
                            </td>
                            <td dir="ltr" style="text-align: right;">
                                <a href="tel:{{ $reg->phone }}" style="color: var(--gold); text-decoration: none; font-weight: 600;">
                                    {{ $reg->phone }}
                                </a>
                            </td>
                            <td dir="ltr" style="text-align: right; font-family: monospace;">{{ $reg->national_id }}</td>
                            <td>
                                {{ $reg->governorate }}
                                @if($reg->city)
                                    <small style="color: var(--text-muted); display: block;">{{ $reg->city }}</small>
                                @endif
                            </td>
                            <td>
                                {{ $reg->age ?? '-' }} سنة
                                <small style="color: var(--text-muted); display: block;">
                                    {{ $reg->gender === 'male' ? 'ذكر' : ($reg->gender === 'female' ? 'أنثى' : '-') }}
                                </small>
                            </td>
                            <td>
                                @if($reg->has_valid_passport)
                                    <span class="pill pill-green">ساري</span>
                                @else
                                    <span class="pill pill-muted">غير متوفر</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.umrah.status', $reg) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="status-select status-{{ $reg->status }}">
                                        @foreach(\App\Models\UmrahRegistration::statusLabels() as $key => $label)
                                            <option value="{{ $key }}" {{ $reg->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td style="font-size: 0.82rem; color: var(--text-muted);">
                                {{ $reg->created_at?->format('Y-m-d') }}
                                <span style="display: block;">{{ $reg->created_at?->format('H:i') }}</span>
                            </td>
                            <td>
                                <form action="{{ route('admin.umrah.destroy', $reg) }}" method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من حذف تسجيل ({{ $reg->full_name }})؟ سيتمكن هذا الجهاز من التسجيل مجدداً بعد الحذف.');"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-danger" title="حذف التسجيل">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
                                <i class="fa-solid fa-kaaba" style="font-size: 2.2rem; color: var(--gold); opacity: 0.5; margin-bottom: 0.75rem; display: block;"></i>
                                لا توجد تسجيلات مطابقة لبحثك حتى الآن.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
            <div style="padding: 1rem 1.25rem; border-top: 1px solid var(--glass-border);">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    .umrah-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }

    .umrah-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--gold);
        font-size: 0.85rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
    }

    .umrah-title {
        font-size: clamp(1.4rem, 2.5vw, 1.85rem);
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 0.25rem;
    }

    .umrah-subtitle {
        color: var(--text-muted);
        font-size: 0.92rem;
    }

    .umrah-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
    }

    .btn-umrah {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.6rem 1.1rem;
        border-radius: 10px;
        font-family: 'Cairo', sans-serif;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }

    .btn-umrah-gold {
        background: linear-gradient(135deg, #c6a136, #e5c358);
        color: #111;
    }

    .btn-umrah-gold:hover {
        filter: brightness(1.08);
    }

    .btn-umrah-outline {
        background: var(--bg-card);
        color: var(--text-main);
        border-color: var(--glass-border);
    }

    .btn-umrah-outline:hover {
        border-color: var(--gold);
        color: var(--gold);
    }

    .btn-umrah-danger-soft {
        background: rgba(239, 68, 68, 0.14);
        color: #f87171;
        border-color: rgba(239, 68, 68, 0.3);
    }

    .btn-umrah-success-soft {
        background: rgba(34, 197, 94, 0.14);
        color: #4ade80;
        border-color: rgba(34, 197, 94, 0.3);
    }

    .umrah-alert {
        padding: 0.9rem 1.15rem;
        border-radius: 12px;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
    }

    .umrah-alert-success {
        background: rgba(34, 197, 94, 0.14);
        border: 1px solid rgba(34, 197, 94, 0.35);
        color: #4ade80;
    }

    .umrah-alert-danger {
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #f87171;
    }

    .umrah-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--glass-border);
        border-radius: 14px;
        padding: 1.1rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .stat-label {
        font-size: 0.82rem;
        color: var(--text-muted);
    }

    .stat-val {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--text-main);
    }

    .winners-panel {
        background: linear-gradient(135deg, rgba(215, 182, 74, 0.12), rgba(215, 182, 74, 0.04));
        border: 1px solid rgba(215, 182, 74, 0.35);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
    }

    .winners-panel-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 800;
        color: var(--gold);
        margin-bottom: 0.75rem;
    }

    .winners-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
    }

    .winner-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.45rem 0.85rem;
        border-radius: 10px;
        background: var(--bg-card);
        border: 1px solid var(--glass-border);
        font-size: 0.88rem;
    }

    .winner-chip-new {
        border-color: var(--gold);
        box-shadow: 0 0 0 2px rgba(215, 182, 74, 0.25);
    }

    .winner-code {
        color: var(--gold);
        font-weight: 800;
        direction: ltr;
    }

    .umrah-card {
        background: var(--bg-card);
        border: 1px solid var(--glass-border);
        border-radius: 14px;
        padding: 1rem 1.25rem;
    }

    .filters-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }

    .filter-item {
        flex: 1;
        min-width: 160px;
    }

    .umrah-input {
        width: 100%;
        padding: 0.6rem 0.85rem;
        font-size: 0.9rem;
    }

    .filter-actions {
        display: flex;
        gap: 0.5rem;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .umrah-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
    }

    .umrah-table th,
    .umrah-table td {
        padding: 0.85rem 1rem;
        text-align: right;
        border-bottom: 1px solid var(--glass-border);
        white-space: nowrap;
    }

    .umrah-table th {
        color: var(--text-muted);
        font-weight: 700;
        font-size: 0.82rem;
        background: rgba(255, 255, 255, 0.02);
    }

    .row-winner {
        background: rgba(215, 182, 74, 0.07);
    }

    .code-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        background: rgba(215, 182, 74, 0.14);
        color: var(--gold);
        font-weight: 800;
        font-size: 0.8rem;
        direction: ltr;
    }

    .pill {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .pill-green {
        background: rgba(34, 197, 94, 0.15);
        color: #4ade80;
    }

    .pill-muted {
        background: rgba(142, 142, 147, 0.15);
        color: var(--text-muted);
    }

    .status-select {
        padding: 4px 8px;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        border: 1px solid var(--glass-border);
        cursor: pointer;
    }

    .btn-icon-danger {
        background: rgba(239, 68, 68, 0.12);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.25);
        width: 34px;
        height: 34px;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .btn-icon-danger:hover {
        background: #ef4444;
        color: #fff;
    }
</style>

<script>
    function copyUmrahLink() {
        const url = @json(route('umrah.index'));
        navigator.clipboard.writeText(url).then(() => {
            const el = document.getElementById('copyLinkText');
            el.textContent = 'تم نسخ الرابط!';
            setTimeout(() => { el.textContent = 'نسخ رابط التسجيل'; }, 2200);
        });
    }
</script>
@endsection
