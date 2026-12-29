<?php

namespace Tests\Feature;

use App\Support\Clinic;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    public static function pages(): array
    {
        return [['/'], ['/about'], ['/services'], ['/contact'], ['/coming-soon'], ['/book-appointment']];
    }

    #[DataProvider('pages')]
    public function test_page_loads_with_booking_and_whatsapp_links(string $url): void
    {
        $this->get($url)
            ->assertOk()
            ->assertSee('href="'.route('book-appointment').'"', false)
            ->assertSee('https://wa.me/919442722617');
    }

    public function test_services_page_lists_every_treatment(): void
    {
        $this->get('/services')->assertSeeInOrder(array_column(config('clinic.treatments'), 'name'));
        $this->assertCount(13, Clinic::treatments());
    }

    public function test_featured_treatments_point_to_real_rows_and_images(): void
    {
        $slugs = Clinic::treatments()->pluck('slug');

        foreach (Clinic::featured() as $item) {
            $this->assertContains($item['service'], $slugs);
        }

        foreach ($slugs as $slug) {
            $this->assertFileExists(public_path("images/photos/services/{$slug}.webp"));
            $this->assertFileExists(public_path("images/photos/services/{$slug}-sm.webp"));
        }
    }

    public function test_every_treatment_has_patient_information(): void
    {
        $this->assertSame(Clinic::treatments()->pluck('slug')->all(), array_keys(config('care')));

        foreach (Clinic::treatments()->concat(Clinic::featured()) as $item) {
            $this->assertNotEmpty($item['care']['good_news']);
            $this->assertNotEmpty($item['care']['symptoms']);
            $this->assertNotEmpty($item['care']['reasons']);
            $this->assertIsArray($item['care']['avoid']);
            $this->assertNotEmpty($item['care']['food_note']);
        }
    }

    public function test_services_page_has_the_film(): void
    {
        $this->get('/services')->assertSee('data-film', false);

        foreach (['services.mp4', 'services-small.mp4', 'services-poster.webp'] as $file) {
            $this->assertFileExists(public_path("videos/{$file}"));
        }
    }

    public function test_every_speciality_has_a_photo(): void
    {
        $this->get('/')->assertSee('Our Specialities');

        foreach (Clinic::featured() as $item) {
            $this->assertNotEmpty($item['photo_alt']);
            $this->assertFileExists(public_path("images/photos/{$item['image']}.webp"));
            $this->assertFileExists(public_path("images/photos/{$item['image']}-sm.webp"));
            $this->assertNotEmpty($item['gallery_alt']);
            $this->assertFileExists(public_path("images/photos/gallery-{$item['image']}.webp"));
            $this->assertFileExists(public_path("images/photos/gallery-{$item['image']}-sm.webp"));
        }
    }

    public function test_homepage_has_the_scroll_driven_treatment_images(): void
    {
        $page = $this->get('/')->assertOk()->assertSee('data-fragments', false);

        foreach (config('clinic.featured') as $item) {
            $page->assertSee($item['full_alt']);
            foreach (['', '-tall'] as $crop) {
                $file = "images/photos/full/{$item['image']}{$crop}.webp";
                $page->assertSee($file, false);
                $this->assertFileExists(public_path($file));
            }
        }
    }

    public function test_valid_enquiry_continues_on_whatsapp(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test Patient', 'phone' => '+91 98765 43210', 'message' => 'Is the clinic open & free on Sunday?',
        ]);

        $response->assertRedirect();
        $target = $response->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/919442722617?text=', $target);
        parse_str(parse_url($target, PHP_URL_QUERY), $query);
        $this->assertSame("Hello Srii Clinic,\nIs the clinic open & free on Sunday?\n\nName: Test Patient\nPhone: +91 98765 43210", $query['text']);
    }

    public function test_invalid_enquiry_is_rejected_and_keeps_input(): void
    {
        $this->from('/contact')
            ->post('/contact', ['name' => 'Test', 'phone' => '123', 'email' => 'nope', 'message' => ''])
            ->assertRedirect('/contact#message')
            ->assertSessionHasErrors(['phone', 'email', 'message'])
            ->assertSessionHasInput('name', 'Test');
    }

    public function test_contact_form_has_a_csrf_token(): void
    {
        $this->get('/contact')->assertSee('name="_token"', false);
    }

    public function test_evening_timetable_matches_the_published_hours(): void
    {
        $this->assertSame(
            ['5:30 to 6 PM', '6 to 8 PM', '8 to 9 PM'],
            array_column(Clinic::evening('weekday'), 'label'),
        );
        $this->assertSame([['start' => 1, 'span' => 9]], array_map(
            fn ($slot) => ['start' => $slot['start'], 'span' => $slot['span']],
            Clinic::evening('sunday'),
        ));
    }

    public function test_unknown_page_shows_the_branded_404(): void
    {
        $this->get('/nothing-here')->assertNotFound()->assertSee('View Services');
    }
}
