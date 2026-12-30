@extends('layouts.student')

@section('content')

<main class="main schedule-page">

    <h1>الجدول الدراسي</h1>


    <p class="schedule-info">
        الصف {{ $student_info->class }}
        - الشعبة {{ $student_info->section }}
    </p>

    <section class="card schedule-card">

        <div class="schedule-result-head">
            <div>
                <h2 class="card-title">جدولي الدراسي</h2>
            </div>
        </div>

        @if ($timetable)

        <div class="schedule-table-wrap">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>اليوم</th>
                        @for ($period = 1; $period <= 6; $period++)
                            <th>الحصة {{ $period }}</th>
                            @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach ($days as $day)
                    <tr>
                        <th>{{ $day }}</th>
                        @for ($period = 1; $period <= 6; $period++)
                            <td>
                            {{ $lessons->get($day . '-' . $period)?->subject ?? '—' }}
                            </td>
                            @endfor
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="schedule-empty">
            <div class="empty-icon">📅</div>
            <h3>لا يوجد جدول دراسي حالياً</h3>
            <p>
                لم يقم المدير بإضافة جدول دراسي لصفك وشعبتك بعد.
            </p>
        </div>
        @endif
    </section>
</main>

@endsection