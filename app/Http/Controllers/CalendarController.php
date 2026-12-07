<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function filter(string $type = 'all', ?string $year = null)
    {
        $data = $this->getCalendarData();

        // Filter by category
        if ($type !== 'all') {
            $data = isset($data[$type])
                ? [$type => $data[$type]]
                : abort(404);
        }

        // Filter by academic year
        if ($year !== null) {
            foreach ($data as $category => $calendars) {
                $data[$category] = array_filter(
                    $calendars,
                    fn($calendar) => $calendar['year'] === $year
                );
            }
        }

        $title = $type === 'all'
            ? 'Academic Calendars'
            : $type;

        return view('pages.calendar', [
            'calendars' => $data,
            'title' => $title,
            'type' => $type,
            'year' => $year,
        ]);
    }

    private function getCalendarData(): array
    {
        return [
            'reception' => [
                [
                    'filename' => 'GSIS AC 2026-2027 (Reception Years).pdf',
                    'fileURL' => 'assets/calendars/Reception Years/GSIS AC 2026-2027 (Reception Years).pdf',
                    'image' => 'assets/calendars/Reception Years/GSIS AC 2026-2027 (Reception Years).png',
                    'year' => '2026-2027',
                ],
            ],

            'year-1-9' => [
                [
                    'filename' => 'Year 1-9 & PreIGCSE_AC_ 2026-2027.pdf',
                    'fileURL' => 'assets/calendars/Year 1-9 & PreIGCSE_AC_ 2026-2027.pdf',
                    'image' => 'assets/calendars/Year 1-9 & PreIGCSE_AC_ 2026-2027.jpeg',
                    'year' => '2026-2027',
                ],
            ],

            'pre-igcse' => [
                [
                    'filename' => 'Year 1-9 & PreIGCSE_AC_ 2026-2027.jpeg',
                    'fileURL' => 'assets/calendars/Year 1-9 & PreIGCSE_AC_ 2026-2027.pdf',
                    'image' => 'assets/calendars/Year 1-9 & PreIGCSE_AC_ 2026-2027.jpeg',
                    'year' => '2026-2027',
                ],
            ],
        ];
    }
}
