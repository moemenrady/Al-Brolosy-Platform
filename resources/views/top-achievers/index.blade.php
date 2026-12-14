<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>التصويت لـ Top Achievers | شركة البرلسي</title>
    <meta name="description" content="صوّت لأفضل الموظفين في كل قسم بشركة البرلسي لاختيار Top 5 Achievers.">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --brand-deep: #24070c;
            --brand-burgundy: #5e1b24;
            --brand-card: #3b0d14;
            --brand-crimson: #B40000;
            --gold: #d7b64a;
            --gold-light: #f0d77b;
            --cream: #f7f3e8;
            --text-muted: #d6bfc3;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--brand-deep);
            background-image: radial-gradient(ellipse at top center, rgba(94, 27, 36, 0.72) 0%, rgba(36, 7, 12, 1) 65%);
            color: var(--cream);
            min-height: 100vh;
            line-height: 1.65;
        }

        .page-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.25rem 4rem;
        }

        /* Header */
        .hero {
            text-align: center;
            margin-bottom: 2rem;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 12px;
            flex-wrap: wrap;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 999px;
            background: rgba(94, 27, 36, 0.6);
            border: 1px solid rgba(215, 182, 74, 0.35);
            color: var(--cream);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 700;
            transition: all 0.2s;
        }

        .back-home:hover {
            border-color: var(--gold);
            color: var(--gold-light);
        }

        .logo-box {
            display: inline-block;
            background: var(--brand-burgundy);
            border: 1px solid rgba(215, 182, 74, 0.38);
            border-radius: 18px;
            padding: 12px 26px;
            margin-bottom: 1rem;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        .logo-box img {
            height: 54px;
            width: auto;
            display: block;
        }

        .hero h1 {
            font-size: clamp(1.7rem, 4vw, 2.45rem);
            font-weight: 900;
            color: #fff;
            margin-bottom: 0.5rem;
        }

        .hero h1 span { color: var(--gold); }

        .hero p {
            color: var(--text-muted);
            max-width: 640px;
            margin: 0 auto 1.25rem;
            font-size: 0.96rem;
        }

        .stats-row {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 14px;
            border-radius: 10px;
            background: rgba(94, 27, 36, 0.45);
            border: 1px solid rgba(215, 182, 74, 0.24);
            font-size: 0.85rem;
        }

        .stat-pill i { color: var(--gold); }

        /* Controls: Search + Department Filter */
        .controls-bar {
            background: rgba(59, 13, 20, 0.85);
            border: 1px solid rgba(215, 182, 74, 0.25);
            border-radius: 18px;
            padding: 1.15rem;
            margin-bottom: 2rem;
            position: sticky;
            top: 12px;
            z-index: 20;
            backdrop-filter: blur(10px);
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.4);
        }

        .search-box {
            position: relative;
            margin-bottom: 0.9rem;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            color: var(--gold);
        }

        .search-input {
            width: 100%;
            padding: 0.72rem 2.6rem 0.72rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(215, 182, 74, 0.28);
            background: rgba(34, 7, 12, 0.9);
            color: #fff;
            font-family: 'Cairo', sans-serif;
            font-size: 0.94rem;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .dept-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .dept-pill {
            border: 1px solid rgba(215, 182, 74, 0.25);
            background: rgba(36, 7, 12, 0.65);
            color: var(--text-muted);
            padding: 6px 13px;
            border-radius: 999px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .dept-pill.active, .dept-pill:hover {
            background: var(--brand-burgundy);
            border-color: var(--gold);
            color: var(--gold-light);
        }

        /* Department Sections */
        .dept-section {
            margin-bottom: 2.25rem;
            background: linear-gradient(180deg, rgba(68, 16, 24, 0.62) 0%, rgba(41, 8, 14, 0.82) 100%);
            border: 1px solid rgba(215, 182, 74, 0.24);
            border-radius: 20px;
            padding: 1.4rem;
        }

        .dept-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 0.9rem;
            margin-bottom: 1.15rem;
            border-bottom: 1px solid rgba(215, 182, 74, 0.18);
        }

        .dept-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--gold-light);
        }

        .dept-count {
            font-size: 0.8rem;
            padding: 3px 10px;
            border-radius: 999px;
            background: rgba(215, 182, 74, 0.14);
            border: 1px solid rgba(215, 182, 74, 0.3);
            color: var(--gold-light);
        }

        .dept-voted-badge {
            display: none;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(215, 182, 74, 0.18);
            border: 1px solid var(--gold);
            color: var(--gold-light);
        }

        .dept-section.has-voted .dept-voted-badge {
            display: inline-flex;
        }

        .emp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 12px;
        }

        .emp-card {
            background: rgba(34, 7, 12, 0.82);
            border: 1px solid rgba(215, 182, 74, 0.18);
            border-radius: 14px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: border-color 0.2s, transform 0.2s;
            position: relative;
        }

        .emp-card:hover {
            border-color: rgba(215, 182, 74, 0.5);
            transform: translateY(-2px);
        }

        .emp-card.voted-for {
            border-color: var(--gold);
            background: rgba(94, 27, 36, 0.65);
            box-shadow: 0 0 0 1px var(--gold);
        }

        /* Compact photo slot */
        .emp-avatar {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            background: var(--brand-burgundy);
            border: 1.5px solid rgba(215, 182, 74, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            position: relative;
        }

        .emp-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .emp-initials {
            font-weight: 800;
            font-size: 0.98rem;
            color: var(--gold-light);
        }

        .emp-info {
            flex: 1;
            min-width: 0;
        }

        .emp-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 2px;
        }

        .emp-meta {
            font-size: 0.76rem;
            color: var(--text-muted);
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .top5-tag {
            font-size: 0.68rem;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 6px;
            background: rgba(215, 182, 74, 0.2);
            color: var(--gold-light);
            border: 1px solid rgba(215, 182, 74, 0.4);
        }

        .emp-action {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
            flex-shrink: 0;
        }

        .vote-count {
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--gold-light);
        }

        .btn-vote {
            border: 1px solid rgba(215, 182, 74, 0.5);
            background: linear-gradient(135deg, #c6a136 0%, #ead078 100%);
            color: #24070c;
            font-family: 'Cairo', sans-serif;
            font-size: 0.78rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-vote:hover:not(:disabled) {
            transform: scale(1.04);
        }

        .btn-vote:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            background: rgba(94, 27, 36, 0.6);
            color: var(--text-muted);
            border-color: rgba(215, 182, 74, 0.2);
        }

        .emp-card.voted-for .btn-vote:disabled {
            opacity: 1;
            background: var(--gold);
            color: #24070c;
            border-color: var(--gold-light);
        }

        .toast-msg {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--brand-burgundy);
            border: 1px solid var(--gold);
            color: #fff;
            padding: 10px 22px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
            z-index: 99;
            display: none;
        }

        .hidden { display: none !important; }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="top-bar">
            <a href="{{ url('/') }}" class="back-home">
                <i class="fa-solid fa-arrow-right"></i>
                <span>العودة للرئيسية</span>
            </a>
            <div class="stat-pill">
                <i class="fa-solid fa-shield-halved"></i>
                <span>تصويت واحد لكل قسم من كل جهاز</span>
            </div>
        </div>

        <header class="hero">
            <div class="logo-box">
                <img src="{{ asset('albrolosy_logo.png') }}" alt="شعار شركة البرلسي">
            </div>
            <h1>التصويت لاختيار <span>Top 5 Achievers</span></h1>
            <p>
                اختر القسم وصوّت للموظف الأكثر تميزاً. يتم عرض أفضل 5 موظفين بالترتيب في كل قسم على الصفحة الرئيسية للشركة.
            </p>
            <div class="stats-row">
                <div class="stat-pill">
                    <i class="fa-solid fa-building"></i>
                    <span>الأقسام: <strong>{{ $groupedEmployees->count() }}</strong></span>
                </div>
                <div class="stat-pill">
                    <i class="fa-solid fa-users"></i>
                    <span>الموظفون: <strong>{{ number_format($totalEmployees) }}</strong></span>
                </div>
                <div class="stat-pill">
                    <i class="fa-solid fa-star"></i>
                    <span>إجمالي الأصوات: <strong id="totalVotesCount">{{ number_format($totalVotes) }}</strong></span>
                </div>
                @if(!$votingActive)
                    <div class="stat-pill" style="border-color: #ef4444; color: #fecaca;">
                        <i class="fa-solid fa-lock"></i>
                        <span>التصويت مغلق حالياً</span>
                    </div>
                @endif
            </div>
        </header>

        <div class="controls-bar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="empSearch" class="search-input" placeholder="ابحث باسم الموظف، المسمى الوظيفي، أو الفرع...">
            </div>
            <div class="dept-pills">
                <button type="button" class="dept-pill active" data-dept="all">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>كل الأقسام</span>
                </button>
                @foreach($groupedEmployees as $dept => $employees)
                    @php $meta = $departmentsMeta[$dept] ?? ['ar' => $dept, 'icon' => 'fa-solid fa-star']; @endphp
                    <button type="button" class="dept-pill" data-dept="{{ $dept }}">
                        <i class="{{ $meta['icon'] }}"></i>
                        <span>{{ $meta['ar'] }} ({{ $employees->count() }})</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div id="departmentsContainer">
            @foreach($groupedEmployees as $dept => $employees)
                @php
                    $meta = $departmentsMeta[$dept] ?? ['ar' => $dept, 'en' => $dept, 'icon' => 'fa-solid fa-star'];
                    $votedEmpId = $votedDepartments[$dept] ?? null;
                @endphp
                <section class="dept-section {{ $votedEmpId ? 'has-voted' : '' }}" data-department="{{ $dept }}">
                    <div class="dept-header">
                        <div class="dept-title">
                            <i class="{{ $meta['icon'] }}"></i>
                            <span>{{ $meta['ar'] }}</span>
                            <span style="font-size: 0.82rem; color: var(--text-muted); font-weight: 600;">({{ $meta['en'] }})</span>
                            <span class="dept-count">{{ $employees->count() }} موظف</span>
                        </div>
                        <div class="dept-voted-badge">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>تم التصويت في هذا القسم</span>
                        </div>
                    </div>

                    <div class="emp-grid">
                        @foreach($employees as $idx => $emp)
                            @php
                                $rank = $idx + 1;
                                $isVotedFor = ((int) $votedEmpId) === $emp->id;
                            @endphp
                            <div class="emp-card {{ $isVotedFor ? 'voted-for' : '' }}"
                                 data-emp-id="{{ $emp->id }}"
                                 data-dept="{{ $dept }}"
                                 data-search="{{ mb_strtolower($emp->name . ' ' . $emp->job_title . ' ' . $emp->branch) }}">
                                <div class="emp-avatar">
                                    @if($emp->photo_url)
                                        <img src="{{ $emp->photo_url }}" alt="{{ $emp->name }}" loading="lazy">
                                    @else
                                        <span class="emp-initials">{{ $emp->initials }}</span>
                                    @endif
                                </div>

                                <div class="emp-info">
                                    <div class="emp-name">{{ $emp->name }}</div>
                                    <div class="emp-meta">
                                        @if($rank <= 5)
                                            <span class="top5-tag">Top #{{ $rank }}</span>
                                        @endif
                                        @if($emp->job_title)
                                            <span>{{ $emp->job_title }}</span>
                                        @endif
                                        @if($emp->branch)
                                            <span>• {{ $emp->branch }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="emp-action">
                                    <div class="vote-count">
                                        <i class="fa-solid fa-star"></i>
                                        <span class="emp-votes-num">{{ number_format($emp->votes_count) }}</span>
                                    </div>
                                    <button type="button"
                                            class="btn-vote"
                                            data-vote-btn="{{ $emp->id }}"
                                            data-dept="{{ $dept }}"
                                            @if(!$votingActive || $votedEmpId) disabled @endif>
                                        @if($isVotedFor)
                                            تم التصويت ✓
                                        @else
                                            تصويت
                                        @endif
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>

    <div id="toastMsg" class="toast-msg"></div>

    <script>
        (function () {
            const TOKEN_KEY = 'albrolosy_ta_device_token';
            const VOTES_KEY = 'albrolosy_ta_votes';
            const votingActive = @json($votingActive);

            function getDeviceToken() {
                let token = localStorage.getItem(TOKEN_KEY);
                if (!token) {
                    token = (window.crypto && crypto.randomUUID)
                        ? crypto.randomUUID()
                        : ('ta-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10));
                    localStorage.setItem(TOKEN_KEY, token);
                }
                return token;
            }

            async function computeFingerprint() {
                const raw = [
                    navigator.userAgent || '',
                    navigator.language || '',
                    screen.width + 'x' + screen.height + 'x' + screen.colorDepth,
                    Intl.DateTimeFormat().resolvedOptions().timeZone || '',
                    navigator.platform || ''
                ].join('|');

                if (window.crypto && crypto.subtle) {
                    const buf = await crypto.subtle.digest('SHA-256', new TextEncoder().encode(raw));
                    return Array.from(new Uint8Array(buf)).map(b => b.toString(16).padStart(2, '0')).join('');
                }
                return 'fp-' + raw.length;
            }

            function showToast(text) {
                const toast = document.getElementById('toastMsg');
                toast.textContent = text;
                toast.style.display = 'block';
                setTimeout(() => { toast.style.display = 'none'; }, 3200);
            }

            function applyDepartmentLock(dept, votedEmpId) {
                const section = document.querySelector(`.dept-section[data-department="${CSS.escape(dept)}"]`);
                if (!section) return;
                section.classList.add('has-voted');
                section.querySelectorAll('.btn-vote').forEach(btn => {
                    btn.disabled = true;
                    if (Number(btn.getAttribute('data-vote-btn')) === Number(votedEmpId)) {
                        btn.textContent = 'تم التصويت ✓';
                        btn.closest('.emp-card')?.classList.add('voted-for');
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', async function () {
                const token = getDeviceToken();
                const fp = await computeFingerprint();

                // Sync device votes from server
                try {
                    const res = await fetch('{{ route("top-achievers.check-device") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ device_token: token, device_fingerprint: fp })
                    });
                    const data = await res.json();
                    if (data.voted_departments) {
                        localStorage.setItem(VOTES_KEY, JSON.stringify(data.voted_departments));
                        Object.entries(data.voted_departments).forEach(([dept, empId]) => {
                            applyDepartmentLock(dept, empId);
                        });
                    }
                } catch (_) {}

                // Department filter pills
                document.querySelectorAll('.dept-pill').forEach(pill => {
                    pill.addEventListener('click', function () {
                        document.querySelectorAll('.dept-pill').forEach(p => p.classList.remove('active'));
                        pill.classList.add('active');
                        const selected = pill.getAttribute('data-dept');
                        document.querySelectorAll('.dept-section').forEach(sec => {
                            sec.classList.toggle('hidden', selected !== 'all' && sec.getAttribute('data-department') !== selected);
                        });
                    });
                });

                // Live search
                document.getElementById('empSearch').addEventListener('input', function (e) {
                    const q = e.target.value.trim().toLowerCase();
                    document.querySelectorAll('.emp-card').forEach(card => {
                        const hay = card.getAttribute('data-search') || '';
                        card.classList.toggle('hidden', q !== '' && !hay.includes(q));
                    });
                });

                // Vote button handler
                document.querySelectorAll('.btn-vote').forEach(btn => {
                    btn.addEventListener('click', async function () {
                        if (!votingActive || btn.disabled) return;
                        const empId = Number(btn.getAttribute('data-vote-btn'));
                        const dept = btn.getAttribute('data-dept');
                        btn.disabled = true;
                        const prevText = btn.textContent;
                        btn.textContent = '...';

                        try {
                            const res = await fetch('{{ route("top-achievers.vote") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    employee_id: empId,
                                    device_token: token,
                                    device_fingerprint: fp
                                })
                            });
                            const data = await res.json();

                            if (res.ok && data.success) {
                                const card = btn.closest('.emp-card');
                                const numEl = card.querySelector('.emp-votes-num');
                                if (numEl) numEl.textContent = Number(data.votes_count).toLocaleString();
                                const totalEl = document.getElementById('totalVotesCount');
                                if (totalEl) {
                                    const cur = parseInt(totalEl.textContent.replace(/,/g, ''), 10) || 0;
                                    totalEl.textContent = (cur + 1).toLocaleString();
                                }
                                applyDepartmentLock(dept, empId);
                                showToast('تم تسجيل صوتك بنجاح في قسم ' + dept);
                            } else if (data.already_voted) {
                                applyDepartmentLock(data.department || dept, data.voted_employee_id);
                                showToast(data.message || 'لقد صوّت بالفعل في هذا القسم.');
                            } else {
                                btn.disabled = false;
                                btn.textContent = prevText;
                                showToast(data.message || 'تعذر تسجيل الصوت.');
                            }
                        } catch (_) {
                            btn.disabled = false;
                            btn.textContent = prevText;
                            showToast('حدث خطأ في الاتصال، حاول مرة أخرى.');
                        }
                    });
                });
            });
        })();
    </script>
</body>
</html>
