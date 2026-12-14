@include('home.styles.top-achievers')

@if(isset($topAchieversByDept) && $topAchieversByDept->isNotEmpty())
<section id="top-achievers" class="ta-section">
    <div class="ta-container">
        <div class="ta-header">
            <div class="ta-pill">
                <i class="fa-solid fa-award"></i>
                <span data-ar="نجوم التميز في البرلسي" data-en="Al-Brolosy Excellence Awards">
                    {{ ($currentLang ?? 'ar') === 'ar' ? 'نجوم التميز في البرلسي' : 'Al-Brolosy Excellence Awards' }}
                </span>
            </div>
            <h2 data-ar="أفضل 5 موظفين في كل قسم" data-en="Top 5 Achievers Per Department">
                {{ ($currentLang ?? 'ar') === 'ar' ? 'أفضل 5 موظفين في كل قسم' : 'Top 5 Achievers Per Department' }}
            </h2>
            <p data-ar="تعرّف على الأعلى تصويتاً وتميزاً في كل إدارة، وشارك بصوتك لدعم نجم قسمك."
               data-en="Meet the top 5 performers across every department and cast your vote for your department's star.">
                {{ ($currentLang ?? 'ar') === 'ar' ? 'تعرّف على الأعلى تصويتاً وتميزاً في كل إدارة، وشارك بصوتك لدعم نجم قسمك.' : 'Meet the top 5 performers across every department and cast your vote for your department\'s star.' }}
            </p>
        </div>

        <div class="ta-dept-tabs" role="tablist">
            @foreach($topAchieversByDept as $dept => $employees)
                @php $meta = $topAchieversMeta[$dept] ?? ['ar' => $dept, 'en' => $dept, 'icon' => 'fa-solid fa-star']; @endphp
                <button type="button"
                        class="ta-dept-tab {{ $loop->first ? 'active' : '' }}"
                        data-ta-tab="ta-panel-{{ \Illuminate\Support\Str::slug($dept) }}">
                    <i class="{{ $meta['icon'] }}"></i>
                    <span data-ar="{{ $meta['ar'] }}" data-en="{{ $meta['en'] }}">
                        {{ ($currentLang ?? 'ar') === 'ar' ? $meta['ar'] : $meta['en'] }}
                    </span>
                </button>
            @endforeach
        </div>

        @foreach($topAchieversByDept as $dept => $employees)
            <div id="ta-panel-{{ \Illuminate\Support\Str::slug($dept) }}"
                 class="ta-dept-panel {{ $loop->first ? 'active' : '' }}">
                <div class="ta-top5-grid">
                    @foreach($employees as $index => $emp)
                        @php $rank = $index + 1; @endphp
                        <div class="ta-card {{ $rank === 1 ? 'rank-1' : '' }}">
                            <span class="ta-rank-badge">#{{ $rank }}</span>

                            <div class="ta-avatar-wrap">
                                @if($emp->photo_url)
                                    <img src="{{ $emp->photo_url }}" alt="{{ $emp->name }}" loading="lazy">
                                @else
                                    <span class="ta-avatar-initials">{{ $emp->initials }}</span>
                                @endif
                            </div>

                            <div class="ta-emp-name" title="{{ $emp->name }}">{{ $emp->name }}</div>
                            @if($emp->job_title)
                                <div class="ta-emp-role">{{ $emp->job_title }}</div>
                            @endif

                            <div class="ta-emp-votes">
                                <i class="fa-solid fa-star"></i>
                                <span>{{ number_format($emp->votes_count) }}</span>
                                <span data-ar="صوت" data-en="votes">{{ ($currentLang ?? 'ar') === 'ar' ? 'صوت' : 'votes' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="ta-footer-cta">
            <a href="{{ route('top-achievers.index') }}" class="ta-vote-btn">
                <i class="fa-solid fa-check-to-slot"></i>
                <span data-ar="صوّت الآن لـ Top Achievers" data-en="Vote Now for Top Achievers">
                    {{ ($currentLang ?? 'ar') === 'ar' ? 'صوّت الآن لـ Top Achievers' : 'Vote Now for Top Achievers' }}
                </span>
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.ta-dept-tab');
    const panels = document.querySelectorAll('.ta-dept-panel');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const targetId = tab.getAttribute('data-ta-tab');
            tabs.forEach(t => t.classList.remove('active'));
            panels.forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            const target = document.getElementById(targetId);
            if (target) target.classList.add('active');
        });
    });
});
</script>
@endif
