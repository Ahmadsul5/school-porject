@extends('layouts.admin')

@section('content')

<main class="main schedule-page">

    <h1>إضافة جدول دراسي</h1>

    <p class="sub">
        الصف {{ $selectedClass }} - الشعبة {{ $selectedSection }}
    </p>

    <section class="card schedule-card">
        <form action="{{ url('/schedule') }}" method="POST">
            @csrf
            <input type="hidden" name="class" value="{{ $selectedClass }}">
            <input type="hidden" name="section" value="{{ $selectedSection }}">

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
                                            value="{{ old('lessons.' . $dayIndex . '.' . $period) }}">
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @error('lessons')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <div class="schedule-actions">
                <button type="submit" class="schedule-save-btn">
                    حفظ الجدول
                </button>
                <a href="{{ url('/schedual') }}" class="schedule-create-btn">
                    رجوع
                </a>
            </div>
        </form>
    </section>
</main>

@endsection