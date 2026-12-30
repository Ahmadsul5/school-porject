@extends('layouts.admin')

@section('content')

<main class="main schedule-page">

    <h1>تعديل الجدول الدراسي</h1>

    <p class="sub">
        الصف {{ $timetable->class }} - الشعبة {{ $timetable->section }}
    </p>

    <section class="card schedule-card">

        <form action="{{ url('/schedule/' . $timetable->id) }}" method="POST">

            @csrf
            @method('PUT')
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
                        @foreach ($days as $dayIndex => $day)
                            <tr>
                                <th>{{ $day }}</th>
                                @for ($period = 1; $period <= 6; $period++)
                                    <td>
                                        <input
                                            type="text"
                                            name="lessons[{{ $dayIndex }}][{{ $period }}]"
                                            placeholder="اسم المادة"
                                            value="{{ old('lessons.' . $dayIndex . '.' . $period, $lessons->get($day . '-' . $period)?->subject) }}">
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="schedule-actions">
                <button type="submit" class="schedule-save-btn">
                    حفظ التعديلات
                </button>
                <a href="{{ url('/schedual?class=' . urlencode($timetable->class) . '&section=' . urlencode($timetable->section)) }}"
                    class="schedule-create-btn">
                    رجوع
                </a>
            </div>
        </form>
    </section>

</main>

@endsection
