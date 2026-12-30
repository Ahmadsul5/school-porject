@extends('layouts.admin')

@section('content')

<main class="main schedule-page">
    @if (session('success'))
    <div class="success-msg">
        {{ session('success') }}
    </div>
    @endif

    <h1>إدارة الجداول الدراسية</h1>
    <p class="sub">اختر الصف والشعبة لعرض جدولها الدراسي أو إنشائه.</p>

    <section class="card schedule-card">
        <h2 class="card-title">اختيار الصف</h2>
        <form method="GET" action="" id="schedule-form">
            <input type="hidden" name="class" id="selected-class"
                value="{{ $selectedClass ?? '' }}">
            <input type="hidden" name="section" id="selected-section"
                value="{{ $selectedSection ?? '' }}">
            <div class="schedule-classes">
                @foreach (['الأول','الثاني','الثالث','الرابع','الخامس','السادس','السابع','الثامن','التاسع','العاشر'] as $class)
                <button type="button"
                    class="class-btn {{ ($selectedClass ?? '') == $class ? 'active' : '' }}"
                    data-class="{{ $class }}">
                    الصف {{ $class }}
                </button>
                @endforeach

            </div>

            <div class="schedule-sections" id="sections-area"
                {{ empty($selectedClass) ? 'hidden' : '' }}>
                <h2 class="card-title">اختيار الشعبة</h2>
                <div class="section-buttons">
                    @for ($section = 1; $section <= 4; $section++)
                        <button type="button"
                        class="section-btn {{ ($selectedSection ?? '') == $section ? 'active' : '' }}"
                        data-section="{{ $section }}">
                        الشعبة {{ $section }}
                        </button>
                        @endfor
                </div>
            </div>
        </form>
    </section>


    @if (!empty($selectedClass) && !empty($selectedSection))

    <section class="card schedule-result">
        <div class="schedule-result-head">
            <div>
                <h2 class="card-title">الجدول الدراسي</h2>
                <p class="schedule-info">
                    الصف {{ $selectedClass }} - الشعبة {{ $selectedSection }}
                </p>
            </div>
        </div>


        {{-- إذا كان الجدول موجوداً --}}

        @if ($timetable)
        <div class="schedule-actions">
            <a href="{{ url('/schedule/' . $timetable->id . '/edit') }}"
                class="schedule-save-btn">
                تعديل الجدول
            </a>
            <form action="{{ url('/schedule/' . $timetable->id) }}" method="POST"
                onsubmit="return confirm('هل أنت متأكد من حذف الجدول كاملاً؟')">
                @csrf
                @method('DELETE')
                <form action="{{ url('/schedule/' . $timetable->id) }}" method="POST"
                    onsubmit="return confirm('هل أنت متأكد من حذف الجدول كاملاً؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">
                        حذف الجدول
                    </button>
                </form>
            </form>
        </div>


        <div class="schedule-table-wrap">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>اليوم</th>
                        <th>الحصة الأولى</th>
                        <th>الحصة الثانية</th>
                        <th>الحصة الثالثة</th>
                        <th>الحصة الرابعة</th>
                        <th>الحصة الخامسة</th>
                        <th>الحصة السادسة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($days as $day)
                    <tr>
                        <th>{{ $day }}</th>
                        @for ($period = 1; $period <= 6; $period++)
                            <td>
                            {{ $lessons[$day][$period] ?? '—' }}
                            </td>
                            @endfor
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        {{-- إذا لم يكن الجدول موجوداً --}}

        @else
        <div class="schedule-empty">
            <div class="empty-icon">📅</div>
            <h3>لا يوجد جدول دراسي لهذه الشعبة</h3>
            <p>يمكنك إنشاء جدول دراسي جديد لهذه الشعبة.</p>
            <a href="/schedule/create?class={{ $selectedClass }}&section={{ $selectedSection }}"
                class="schedule-create-btn">
                + إضافة جدول
            </a>
        </div>
        @endif
    </section>
    @endif

</main>


<script>
    const classButtons = document.querySelectorAll('.class-btn');
    const sectionButtons = document.querySelectorAll('.section-btn');
    const sectionsArea = document.getElementById('sections-area');
    const selectedClassInput = document.getElementById('selected-class');
    const selectedSectionInput = document.getElementById('selected-section');
    const scheduleForm = document.getElementById('schedule-form');


    // اختيار الصف
    classButtons.forEach(button => {

        button.addEventListener('click', function() {
            selectedClassInput.value = this.dataset.class;
            selectedSectionInput.value = '';
            sectionsArea.hidden = false;
            classButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            sectionButtons.forEach(btn => btn.classList.remove('active'));
        });
    });


    // اختيار الشعبة
    sectionButtons.forEach(button => {

        button.addEventListener('click', function() {
            selectedSectionInput.value = this.dataset.section;
            scheduleForm.submit();
        });
    });
</script>

@endsection