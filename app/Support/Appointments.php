<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/** Which days and start times people can ask for, worked out from the clinic hours. */
class Appointments
{
    public const ONLINE = 'online';

    private const DAYS_AHEAD = 14;

    private const MINUTES = 30;

    /** Clinics plus the online option, keyed by the value the form submits. */
    public static function places(): array
    {
        return [
            ...collect(config('clinic.locations'))->keyBy('key')->all(),
            self::ONLINE => config('clinic.online'),
        ];
    }

    /** @return array<int, string> */
    public static function treatments(): array
    {
        return ['General Consultation', ...array_column(config('clinic.treatments'), 'name')];
    }

    /** The next two weeks in clinic time, skipping today once its last start time has passed. */
    public static function dates(): array
    {
        $first = self::now()->startOfDay();

        if (collect(array_keys(self::places()))->every(fn ($place) => self::times($place, $first->toDateString()) === [])) {
            $first->addDay();
        }

        return array_map(fn ($offset) => $first->copy()->addDays($offset), range(0, self::DAYS_AHEAD - 1));
    }

    /** Start times still open to request, as 24-hour "HH:MM". */
    public static function times(string $place, string $date): array
    {
        $day = Carbon::parse($date, 'Asia/Kolkata');

        return array_values(array_filter(
            self::startTimes($place, $day->isSunday() ? 'sunday' : 'weekday'),
            fn ($time) => $day->copy()->setTimeFromTimeString($time)->isAfter(self::now()),
        ));
    }

    public static function startTimes(string $place, string $day): array
    {
        $times = [];

        foreach (self::places()[$place]['sessions'][$day] ?? [] as [$from, $to]) {
            for ($at = Carbon::parse($from); $at->lt(Carbon::parse($to)); $at->addMinutes(self::MINUTES)) {
                $times[] = $at->format('H:i');
            }
        }

        return $times;
    }

    public static function label(string $time): string
    {
        return Carbon::parse($time)->format('g:i A');
    }

    private static function now(): Carbon
    {
        return Carbon::now('Asia/Kolkata');
    }
}
