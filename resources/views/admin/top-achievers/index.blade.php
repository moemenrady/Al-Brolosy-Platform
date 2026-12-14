@extends('layouts.admin')

@section('title', 'إدارة Top Achievers')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--gold);">
                <i class="fa-solid fa-award me-2"></i> إدارة Top Achievers (أفضل 5 في كل قسم)
            </h2>
            <p class="text-muted mb-0">إضافة/تعديل الموظفين، رفع صورهم، تحديد الترتيب اليدوي (1–5)، وإدارة التصويت.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('top-achievers.index') }}" target="_blank" class="btn btn-outline-warning btn-sm">
                <i class="fa-solid fa-external-link-alt me-1"></i> فتح صفحة التصويت
            </a>

            <form method="POST" action="{{ route('admin.top-achievers.toggle-voting') }}">
                @csrf
                <button type="submit" class="btn btn-sm {{ $votingActive ? 'btn-danger' : 'btn-success' }}">
                    <i class="fa-solid {{ $votingActive ? 'fa-lock' : 'fa-lock-open' }} me-1"></i>
                    {{ $votingActive ? 'إغلاق التصويت' : 'فتح التصويت' }}
                </button>
            </form>

            <form method="POST" action="{{ route('admin.top-achievers.reset-votes') }}"
                  onsubmit="return confirm('هل أنت متأكد من تصفير جميع الأصوات؟');">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fa-solid fa-rotate-left me-1"></i> تصفير الأصوات
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">إجمالي الموظفين</div>
                <div class="fs-4 fw-bold">{{ number_format($totalEmployees) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">إجمالي الأصوات</div>
                <div class="fs-4 fw-bold" style="color: var(--gold);">{{ number_format($totalVotes) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small">حالة التصويت</div>
                <div class="fs-5 fw-bold">{{ $votingActive ? 'مفتوح' : 'مغلق' }}</div>
            </div>
        </div>
    </div>

    <!-- Add Employee -->
    <div class="card p-3 mb-4 border-0 shadow-sm">
        <h5 class="fw-bold mb-3"><i class="fa-solid fa-user-plus me-1"></i> إضافة موظف جديد</h5>
        <form method="POST" action="{{ route('admin.top-achievers.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-3">
                <label class="form-label small">الاسم</label>
                <input type="text" name="name" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small">القسم</label>
                <select name="department" class="form-select form-select-sm" required>
                    @foreach($departmentsMeta as $deptKey => $meta)
                        <option value="{{ $deptKey }}">{{ $meta['ar'] }} ({{ $deptKey }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">المسمى الوظيفي</label>
                <input type="text" name="job_title" class="form-control form-control-sm">
            </div>
            <div class="col-md-1">
                <label class="form-label small">الفرع</label>
                <input type="text" name="branch" class="form-control form-control-sm">
            </div>
            <div class="col-md-1">
                <label class="form-label small">ترتيب (1-5)</label>
                <input type="number" name="manual_rank" min="1" max="5" class="form-control form-control-sm" placeholder="-">
            </div>
            <div class="col-md-2">
                <label class="form-label small">الصورة</label>
                <input type="file" name="photo" accept="image/*" class="form-control form-control-sm">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">إضافة</button>
            </div>
        </form>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.top-achievers.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="department" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $selectedDepartment === 'all' ? 'selected' : '' }}>كل الأقسام</option>
                @foreach($departmentsMeta as $deptKey => $meta)
                    <option value="{{ $deptKey }}" {{ $selectedDepartment === $deptKey ? 'selected' : '' }}>
                        {{ $meta['ar'] }} ({{ $deptKey }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="بحث بالاسم أو المسمى أو الفرع...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">بحث</button>
            <a href="{{ route('admin.top-achievers.index') }}" class="btn btn-secondary btn-sm">إعادة ضبط</a>
        </div>
    </form>

    <!-- Employees Table -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>الاسم والمسمى</th>
                        <th>القسم</th>
                        <th>الفرع</th>
                        <th>الأصوات</th>
                        <th>ترتيب يدوي (1-5)</th>
                        <th>تحديث الصورة / البيانات</th>
                        <th>حذف</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                        <tr>
                            <td>
                                @if($emp->photo_url)
                                    <img src="{{ $emp->photo_url }}" alt="{{ $emp->name }}" style="width:44px;height:44px;object-fit:cover;border-radius:10px;">
                                @else
                                    <div style="width:44px;height:44px;border-radius:10px;background:#5e1b24;color:#f0d77b;display:flex;align-items:center;justify-content:center;font-weight:800;">
                                        {{ $emp->initials }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.top-achievers.update', $emp) }}" enctype="multipart/form-data" id="upd-{{ $emp->id }}" class="d-none">
                                    @csrf
                                    @method('PATCH')
                                </form>
                                <input type="text" form="upd-{{ $emp->id }}" name="name" value="{{ $emp->name }}" class="form-control form-control-sm mb-1" required>
                                <input type="text" form="upd-{{ $emp->id }}" name="job_title" value="{{ $emp->job_title }}" class="form-control form-control-sm" placeholder="المسمى الوظيفي">
                            </td>
                            <td>
                                <select form="upd-{{ $emp->id }}" name="department" class="form-select form-select-sm">
                                    @foreach($departmentsMeta as $deptKey => $meta)
                                        <option value="{{ $deptKey }}" {{ $emp->department === $deptKey ? 'selected' : '' }}>{{ $meta['ar'] }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" form="upd-{{ $emp->id }}" name="branch" value="{{ $emp->branch }}" class="form-control form-control-sm" style="max-width:110px;">
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">{{ $emp->votes_count }}</span>
                            </td>
                            <td>
                                <input type="number" form="upd-{{ $emp->id }}" name="manual_rank" value="{{ $emp->manual_rank }}" min="1" max="5" class="form-control form-control-sm" style="width:70px;" placeholder="-">
                            </td>
                            <td>
                                <div class="d-flex gap-1 align-items-center">
                                    <input type="file" form="upd-{{ $emp->id }}" name="photo" accept="image/*" class="form-control form-control-sm" style="max-width:165px;">
                                    <button type="submit" form="upd-{{ $emp->id }}" class="btn btn-sm btn-success">حفظ</button>
                                </div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.top-achievers.destroy', $emp) }}" onsubmit="return confirm('حذف هذا الموظف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $employees->links() }}
        </div>
    </div>
</div>
@endsection
