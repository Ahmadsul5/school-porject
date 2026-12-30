<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Timetable;
use App\Models\TimetableLesson;
use Illuminate\Support\Facades\DB;

class schedualController extends Controller
{

    // هاد جزء الجدول 

    public function Schedule(Request $request)
    {
        $selectedClass = $request->class;
        $selectedSection = $request->section;
        $timetable = null;
        $days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس'];
        $admin = Admin::find(session('user_id'));

        if ($selectedClass && $selectedSection) {
            $timetable = Timetable::with('lessons')
                ->where('class', $selectedClass)
                ->where('section', $selectedSection)
                ->first();
        }

        $lessons = [];
        if ($timetable) {
            foreach ($timetable->lessons as $lesson) {
                $lessons[$lesson->day][$lesson->period] = $lesson->subject;
            }
        }

        return view('admin.schedule', compact(
            'selectedClass',
            'selectedSection',
            'timetable',
            'admin',
            'days',
            'lessons'
        ));
    }



    public function addSchedule(Request $request)
    {
        $admin = Admin::find(session('user_id'));
        $selectedClass = $request->class;
        $selectedSection = $request->section;
        $days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس'];

        return view('admin.add-schedule', compact('admin', 'selectedClass', 'selectedSection', 'days'));
    }



    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'class' => 'required|string',
            'section' => 'required|string',
            'lessons' => 'required|array',
            'lessons.*' => 'required|array',
            'lessons.*.*' => 'nullable|string|max:100',
        ]);

        $days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس'];

        DB::transaction(function () use ($validated, $days) {

            $timetable = Timetable::create([
                'class' => $validated['class'],
                'section' => $validated['section'],
            ]);

            foreach ($days as $dayIndex => $day) {

                for ($period = 1; $period <= 6; $period++) {
                    $subject = $validated['lessons'][$dayIndex][$period] ?? null;
                    $timetable->lessons()->create([
                        'day' => $day,
                        'period' => $period,
                        'subject' => $subject,
                    ]);
                }
            }
        });

        return redirect('/schedual?class=' . urlencode($validated['class']) .
            '&section=' . urlencode($validated['section']))
            ->with('success', 'تم إنشاء الجدول الدراسي بنجاح');
    }


    public function editSchedule($id)
    {
        $admin = Admin::find(session('user_id'));
        $days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس'];
        $timetable = Timetable::with('lessons')->findOrFail($id);
        $lessons = $timetable->lessons->keyBy(function ($lesson) {
            return $lesson->day . '-' . $lesson->period;
        });

        return view('admin.edit-schedule', compact('admin', 'timetable', 'days', 'lessons'));
    }



    public function updateSchedule(Request $request, $id)
    {
        $days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس',];

        $validated = $request->validate([
            'lessons' => 'required|array',
            'lessons.*' => 'required|array',
            'lessons.*.*' => 'nullable|string|max:100',
        ]);

        $timetable = Timetable::findOrFail($id);


        DB::transaction(function () use ($validated, $days, $timetable) {

            foreach ($days as $dayIndex => $day) {
                for ($period = 1; $period <= 6; $period++) {
                    $subject = $validated['lessons'][$dayIndex][$period] ?? null;
                    $timetable->lessons()->updateOrCreate(
                        [
                            'day' => $day,
                            'period' => $period,
                        ],
                        [
                            'subject' => $subject,
                        ]
                    );
                }
            }
        });

        return redirect('/schedual?class=' . urlencode($timetable->class) .
            '&section=' . urlencode($timetable->section))
            ->with('success', 'تم تعديل الجدول بنجاح');
    }



    public function deleteSchedule($id)
    {
        $timetable = Timetable::findOrFail($id);
        $class = $timetable->class;
        $section = $timetable->section;
        $timetable->delete();

        return redirect('/schedual?class=' . urlencode($class) .
            '&section=' . urlencode($section))
            ->with('success', 'تم حذف الجدول الدراسي بنجاح');
    }
}
