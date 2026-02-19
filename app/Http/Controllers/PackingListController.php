<?php

namespace App\Http\Controllers;

class PackingListController extends Controller
{
    private array $validDays = ['mon', 'tue', 'wed', 'thu', 'fri'];

    public function redirect()
    {
        $now = new \DateTime('now', new \DateTimeZone('America/New_York'));
        $dayIndex = (int) $now->format('w'); // 0=Sun … 6=Sat
        $isAfterNoon = (int) $now->format('G') >= 12;
        $weekdays = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];

        $slug = $weekdays[$dayIndex];
        if ($isAfterNoon) {
            $slug = $weekdays[($dayIndex + 1) % 7];
        }
        if (in_array($slug, ['sun', 'sat'])) {
            $slug = 'mon';
        }

        return redirect('/' . $slug);
    }

    public function api(string $day)
    {
        if (!in_array($day, $this->validDays)) {
            return response()->json(['error' => 'Invalid day'], 404);
        }

        return response()->json(['day' => $day, ...config('packing.' . $day)]);
    }

    public function show(string $day)
    {
        if (!in_array($day, $this->validDays)) {
            return redirect('/mon');
        }

        $now = new \DateTime('now', new \DateTimeZone('America/New_York'));
        $dayIndex = (int) $now->format('w'); // 0=Sun … 6=Sat
        $isAfterNoon = (int) $now->format('G') >= 12;

        // Nav labels for Mon–Fri (dayIndex 1–5)
        $labels = ['Mon' => '', 'Tue' => '', 'Wed' => '', 'Thu' => '', 'Fri' => ''];
        $keys = array_keys($labels);

        if (in_array($dayIndex, [0, 6])) {
            $labels['Mon'] = 'next';
        } elseif ($isAfterNoon) {
            // dayIndex 1=Mon…5=Fri; next day is dayIndex offset in 0-based keys array
            if ($dayIndex >= 1 && $dayIndex < 5) {
                $labels[$keys[$dayIndex]] = 'tmrw';
            }
        } else {
            if ($dayIndex >= 1 && $dayIndex <= 5) {
                $labels[$keys[$dayIndex - 1]] = 'today';
            }
        }

        return view('packing.show', [
            'day'    => $day,
            'labels' => $labels,
            'data'   => config('packing.' . $day),
        ]);
    }
}
