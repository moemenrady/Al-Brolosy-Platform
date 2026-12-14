@extends('layouts.admin')

@section('title', 'إدارة Top Achievers')

@section('content')
<div class="ta-admin-wrap">
    <!-- Header -->
    <div class="ta-admin-header">
        <div>
            <div class="ta-admin-breadcrumb">
                <i class="fa-solid fa-award"></i>
                <span>المسابقات والتميز</span>
            </div>
            <h1 class="ta-admin-title">إدارة Top Achievers (أفضل 5 في كل قسم)</h1>
            <p class="ta-admin-subtitle">إضافة وتعديل الموظفين، رفع صورهم، تحديد الترتيب اليدوي (1–5)، وإدارة التصويت.</p>
        </div>

        <div class="ta-admin-actions">
            <a href="{{ route('top-achievers.index') }}" target="_blank" class="ta-btn ta-btn-outline">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>معاينة صفحة التصويت</span>
            </a>

            <form method="POST" action="{{ route('admin.top-achievers.toggle-voting') }}" style="display:inline;">
                @csrf
                <button type="submit" class="ta-btn {{ $votingActive ? 'ta-btn-danger-soft' : 'ta-btn-success-soft' }}">
                    <i class="fa-solid {{ $votingActive ? 'fa-lock' : 'fa-lock-open' }}"></i>
                    <span>{{ $votingActive ? 'إغلاق التصويت' : 'فتح التصويت' }}</span>
                </button>
            </form>

            <form method="POST" action="{{ route('admin.top-achievers.reset-votes') }}" style="display:inline;"
                  onsubmit="return confirm('هل أنت متأكد من تصفير جميع الأصوات؟');">
                @csrf
                <button type="submit" class="ta-btn ta-btn-danger-soft">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>تصفير الأصوات</span>
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="ta-alert ta-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="ta-alert ta-alert-danger">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Stats -->
    <div class="ta-stats-grid">
        <div class="ta-stat-card">
            <div class="ta-stat-icon" style="color: var(--gold); background: rgba(215, 182, 74, 0.14);">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div class="ta-stat-label">إجمالي الموظفين</div>
                <div class="ta-stat-val">{{ number_format($totalEmployees) }}</div>
            </div>
        </div>

        <div class="ta-stat-card">
            <div class="ta-stat-icon" style="color: #38bdf8; background: rgba(56, 189, 248, 0.14);">
                <i class="fa-solid fa-star"></i>
            </div>
            <div>
                <div class="ta-stat-label">إجمالي الأصوات</div>
                <div class="ta-stat-val">{{ number_format($totalVotes) }}</div>
            </div>
        </div>

        <div class="ta-stat-card">
            <div class="ta-stat-icon" style="color: {{ $votingActive ? '#4ade80' : '#f87171' }}; background: {{ $votingActive ? 'rgba(74, 222, 128, 0.14)' : 'rgba(248, 113, 113, 0.14)' }};">
                <i class="fa-solid {{ $votingActive ? 'fa-circle-play' : 'fa-circle-pause' }}"></i>
            </div>
            <div>
                <div class="ta-stat-label">حالة التصويت</div>
                <div class="ta-stat-val" style="font-size: 1.15rem; color: {{ $votingActive ? '#4ade80' : '#f87171' }};">
                    {{ $votingActive ? 'مفتوح حالياً' : 'مغلق' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Add Employee Card -->
    <div class="ta-panel">
        <h3 class="ta-panel-title">
            <i class="fa-solid fa-user-plus"></i>
            <span>إضافة موظف جديد</span>
        </h3>
        <form method="POST" action="{{ route('admin.top-achievers.store') }}" enctype="multipart/form-data" class="ta-add-grid">
            @csrf
            <div class="ta-field">
                <label>الاسم *</label>
                <input type="text" name="name" class="ta-input" placeholder="اسم الموظف" required>
            </div>
            <div class="ta-field">
                <label>القسم *</label>
                <select name="department" class="ta-input" required>
                    @foreach($departmentsMeta as $deptKey => $meta)
                        <option value="{{ $deptKey }}">{{ $meta['ar'] }} ({{ $deptKey }})</option>
                    @endforeach
                </select>
            </div>
            <div class="ta-field">
                <label>المسمى الوظيفي</label>
                <input type="text" name="job_title" class="ta-input" placeholder="مثال: Senior Consultant">
            </div>
            <div class="ta-field">
                <label>الفرع</label>
                <input type="text" name="branch" class="ta-input" placeholder="مثال: Head Office">
            </div>
            <div class="ta-field">
                <label>ترتيب يدوي (1-5)</label>
                <input type="number" name="manual_rank" min="1" max="5" class="ta-input" placeholder="-">
            </div>
            <div class="ta-field">
                <label>الصورة</label>
                <input type="file" name="photo" accept="image/*" class="ta-input ta-file-input">
            </div>
            <div class="ta-field ta-field-btn">
                <button type="submit" class="ta-btn ta-btn-gold" style="width: 100%; justify-content: center;">
                    <i class="fa-solid fa-plus"></i>
                    <span>إضافة</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.top-achievers.index') }}" class="ta-filter-bar">
        <select name="department" class="ta-input" style="max-width: 280px;" onchange="this.form.submit()">
            <option value="all" {{ $selectedDepartment === 'all' ? 'selected' : '' }}>كل الأقسام</option>
            @foreach($departmentsMeta as $deptKey => $meta)
                <option value="{{ $deptKey }}" {{ $selectedDepartment === $deptKey ? 'selected' : '' }}>
                    {{ $meta['ar'] }} ({{ $deptKey }})
                </option>
            @endforeach
        </select>

        <input type="text" name="search" value="{{ $search }}" class="ta-input" style="flex: 1; min-width: 220px;" placeholder="بحث بالاسم أو المسمى الوظيفي أو الفرع...">

        <button type="submit" class="ta-btn ta-btn-gold">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>بحث</span>
        </button>

        <a href="{{ route('admin.top-achievers.index') }}" class="ta-btn ta-btn-outline">إعادة ضبط</a>
    </form>

    <!-- Employees Table -->
    <div class="ta-table-card">
        <div class="ta-table-scroll">
            <table class="ta-table">
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>الاسم والمسمى</th>
                        <th>القسم</th>
                        <th>الفرع</th>
                        <th>الأصوات</th>
                        <th>ترتيب (1-5)</th>
                        <th>تحديث الصورة / الحفظ</th>
                        <th>حذف</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                        <tr>
                            <td>
                                @if($emp->photo_url)
                                    <img src="{{ $emp->photo_url }}" alt="{{ $emp->name }}" class="ta-thumb">
                                @else
                                    <div class="ta-thumb-initials">{{ $emp->initials }}</div>
                                @endif
                            </td>
                            <td style="min-width: 230px;">
                                <form method="POST" action="{{ route('admin.top-achievers.update', $emp) }}" enctype="multipart/form-data" id="upd-{{ $emp->id }}" style="display:none;">
                                    @csrf
                                    @method('PATCH')
                                </form>
                                <input type="text" form="upd-{{ $emp->id }}" name="name" value="{{ $emp->name }}" class="ta-input ta-input-sm" style="margin-bottom: 6px;" required>
                                <input type="text" form="upd-{{ $emp->id }}" name="job_title" value="{{ $emp->job_title }}" class="ta-input ta-input-sm" placeholder="المسمى الوظيفي">
                            </td>
                            <td style="min-width: 170px;">
                                <select form="upd-{{ $emp->id }}" name="department" class="ta-input ta-input-sm">
                                    @foreach($departmentsMeta as $deptKey => $meta)
                                        <option value="{{ $deptKey }}" {{ $emp->department === $deptKey ? 'selected' : '' }}>{{ $meta['ar'] }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td style="min-width: 120px;">
                                <input type="text" form="upd-{{ $emp->id }}" name="branch" value="{{ $emp->branch }}" class="ta-input ta-input-sm" placeholder="الفرع">
                            </td>
                            <td>
                                <span class="ta-votes-badge">{{ number_format($emp->votes_count) }}</span>
                            </td>
                            <td style="width: 85px;">
                                <input type="number" form="upd-{{ $emp->id }}" name="manual_rank" value="{{ $emp->manual_rank }}" min="1" max="5" class="ta-input ta-input-sm" placeholder="-" style="text-align: center;">
                            </td>
                            <td style="min-width: 230px;">
                                <div class="ta-update-cell">
                                    <input type="file" form="upd-{{ $emp->id }}" name="photo" accept="image/*" class="ta-input ta-input-sm ta-file-input">
                                    <button type="submit" form="upd-{{ $emp->id }}" class="ta-btn ta-btn-success-soft ta-btn-sm">حفظ</button>
                                </div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.top-achievers.destroy', $emp) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الموظف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ta-btn ta-btn-danger-soft ta-btn-sm" title="حذف">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="ta-pagination">
            {{ $employees->links() }}
        </div>
    </div>
</div>

<style>
.ta-admin-wrap {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.ta-admin-header {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
}

.ta-admin-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    color: var(--gold);
    font-weight: 700;
    margin-bottom: 4px;
}

.ta-admin-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-main);
    margin: 0 0 4px;
}

.ta-admin-subtitle {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin: 0;
}

.ta-admin-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.ta-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 15px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.86rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.2s ease;
}

.ta-btn-sm {
    padding: 6px 11px;
    font-size: 0.8rem;
}

.ta-btn-gold {
    background: linear-gradient(135deg, #c6a136, #ead078);
    color: #140407;
}

.ta-btn-outline {
    background: var(--bg-card);
    border-color: var(--glass-border);
    color: var(--text-main);
}

.ta-btn-outline:hover {
    border-color: var(--gold);
    color: var(--gold);
}

.ta-btn-success-soft {
    background: rgba(34, 197, 94, 0.14);
    border-color: rgba(34, 197, 94, 0.4);
    color: #4ade80;
}

.ta-btn-danger-soft {
    background: rgba(239, 68, 68, 0.14);
    border-color: rgba(239, 68, 68, 0.4);
    color: #f87171;
}

.ta-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 600;
}

.ta-alert-success {
    background: rgba(34, 197, 94, 0.14);
    border: 1px solid rgba(34, 197, 94, 0.4);
    color: #4ade80;
}

.ta-alert-danger {
    background: rgba(239, 68, 68, 0.14);
    border: 1px solid rgba(239, 68, 68, 0.4);
    color: #fca5a5;
}

.ta-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
}

.ta-stat-card {
    background: var(--bg-card);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 14px;
}

.ta-stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.ta-stat-label {
    font-size: 0.82rem;
    color: var(--text-muted);
}

.ta-stat-val {
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--text-main);
}

.ta-panel {
    background: var(--bg-card);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    padding: 1.25rem;
}

.ta-panel-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--gold);
    margin: 0 0 1rem;
}

.ta-add-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 10px;
    align-items: end;
}

.ta-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.ta-field label {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--text-muted);
}

.ta-input {
    width: 100%;
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid var(--glass-border);
    background: var(--bg-main);
    color: var(--text-main);
    font-family: inherit;
    font-size: 0.86rem;
}

.ta-input:focus {
    outline: none;
    border-color: var(--gold);
}

.ta-input-sm {
    padding: 6px 10px;
    font-size: 0.82rem;
}

.ta-file-input {
    padding: 5px 8px;
}

.ta-filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.ta-table-card {
    background: var(--bg-card);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    overflow: hidden;
}

.ta-table-scroll {
    overflow-x: auto;
}

.ta-table {
    width: 100%;
    border-collapse: collapse;
    text-align: right;
}

.ta-table th {
    padding: 12px 14px;
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--gold);
    border-bottom: 1px solid var(--glass-border);
    white-space: nowrap;
}

.ta-table td {
    padding: 10px 14px;
    border-bottom: 1px solid var(--glass-border);
    vertical-align: middle;
}

.ta-thumb {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    object-fit: cover;
    border: 1px solid rgba(215, 182, 74, 0.45);
    display: block;
}

.ta-thumb-initials {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #5e1b24;
    border: 1px solid rgba(215, 182, 74, 0.45);
    color: #f0d77b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.9rem;
}

.ta-votes-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(215, 182, 74, 0.16);
    border: 1px solid rgba(215, 182, 74, 0.4);
    color: var(--gold);
    font-weight: 800;
    font-size: 0.84rem;
}

.ta-update-cell {
    display: flex;
    align-items: center;
    gap: 6px;
}

.ta-pagination {
    padding: 14px;
}

@media (max-width: 768px) {
    .ta-stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
