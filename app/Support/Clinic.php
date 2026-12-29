<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** Read access to the content in config/clinic.php. */
class Clinic
{
    /** Homepage gallery treatments. */
    public static function featured(): Collection
    {
        return self::prepare(config('clinic.featured'));
    }

    /** Every treatment listed on the services page. */
    public static function treatments(): Collection
    {
        return self::prepare(config('clinic.treatments'));
    }

    /** This site's booking page, unless CLINIC_BOOKING_URL sends people elsewhere. */
    public static function bookingUrl(?string $treatment = null): string
    {
        return config('clinic.booking_url') ?: route('book-appointment', array_filter(['treatment' => $treatment]));
    }

    public static function whatsappUrl(?string $message = null): string
    {
        $url = 'https://wa.me/'.config('clinic.whatsapp');

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }

    /**
     * Timetable rows for one evening. Columns are half-hour steps from 4:30 PM.
     *
     * @return array<int, array{location: string, key: string, start: int, span: int, label: string}>
     */
    public static function evening(string $day): array
    {
        $slots = [];

        foreach (config('clinic.locations') as $location) {
            foreach ($location['sessions'][$day] as [$from, $to]) {
                $slots[] = [
                    'location' => $location['name'],
                    'key' => $location['key'],
                    'start' => self::column($from),
                    'span' => self::column($to) - self::column($from),
                    'label' => self::clock($from).' to '.self::clock($to).' PM',
                ];
            }
        }

        usort($slots, fn ($a, $b) => $a['start'] <=> $b['start']);

        return $slots;
    }

    private static function prepare(array $items): Collection
    {
        return collect($items)->map(fn (array $item) => [
            ...$item,
            'description' => $item['description'] ?? config('clinic.default_description'),
            'care' => config('care.'.($item['service'] ?? $item['slug'])),
            'image_url' => isset($item['gallery_alt'])
                ? asset("images/photos/gallery-{$item['image']}.webp")
                : asset("images/photos/services/{$item['slug']}.webp"),
            'photo_url' => isset($item['photo_alt']) ? asset("images/photos/{$item['image']}.webp") : null,
            'booking_url' => self::bookingUrl($item['service'] ?? $item['slug']),
            'whatsapp_url' => self::whatsappUrl("Hello Srii Clinic, I would like to ask about {$item['name']}."),
        ]);
    }

    private static function column(string $time): int
    {
        [$hours, $minutes] = array_map('intval', explode(':', $time));

        return intdiv($hours * 60 + $minutes - (16 * 60 + 30), 30) + 1;
    }

    private static function clock(string $time): string
    {
        [$hours, $minutes] = explode(':', $time);

        return ((int) $hours - 12).($minutes === '00' ? '' : ":{$minutes}");
    }
}
