<?php

namespace Tests\Feature;

use App\Support\Appointments;
use App\Support\Clinic;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Wednesday, 6:10 PM in India.
        Carbon::setTestNow(Carbon::parse('2027-01-06 18:10', 'Asia/Kolkata'));
    }

    private function details(array $changes = []): array
    {
        return [
            'place' => 'virudhunagar', 'treatment' => 'Acne Treatment', 'date' => '2027-01-07', 'time' => '18:30',
            'name' => 'Test Patient', 'phone' => '98765 43210', 'town' => 'Virudhunagar', 'email' => '', 'notes' => '', ...$changes,
        ];
    }

    private function message(array $details): string
    {
        $target = $this->post('/book-appointment', $details)->assertSessionHasNoErrors()->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/919442722617?text=', $target);
        parse_str(parse_url($target, PHP_URL_QUERY), $query);

        return $query['text'];
    }

    public function test_a_valid_request_opens_whatsapp_with_the_details(): void
    {
        $this->assertSame(
            "Hello Srii Clinic, I would like to request an appointment.\n\nClinic: Virudhunagar\nFor: Acne Treatment\nDate: Thursday, 7 January 2027\nTime: 6:30 PM\n\nName: Test Patient\nPhone: 98765 43210\nTown: Virudhunagar",
            $this->message($this->details()),
        );
    }

    public function test_start_times_follow_the_published_hours(): void
    {
        $this->assertSame(['18:00', '18:30', '19:00', '19:30'], Appointments::startTimes('virudhunagar', 'weekday'));
        $this->assertSame([], Appointments::startTimes('virudhunagar', 'sunday'));
        $this->assertSame(['17:30', '20:00', '20:30'], Appointments::startTimes('soolakkarai', 'weekday'));
    }

    public function test_closed_days_wrong_times_and_past_times_are_refused(): void
    {
        foreach ([
            ['date' => '2027-01-10'],                                   // Sunday, clinic closed
            ['place' => 'soolakkarai'],                                 // 6:30 PM is not a Soolakkarai time
            ['date' => '2027-01-06', 'time' => '18:00'],                // ten minutes ago
        ] as $changes) {
            $this->post('/book-appointment', $this->details($changes))->assertSessionHasErrors('time');
        }

        foreach (['2027-01-05', '2027-02-20', 'tomorrow'] as $date) {
            $this->post('/book-appointment', $this->details(['date' => $date]))->assertSessionHasErrors('date');
        }
    }

    public function test_online_consultations_need_an_email(): void
    {
        $online = $this->details(['place' => 'online', 'time' => '10:30']);

        $this->post('/book-appointment', $online)->assertSessionHasErrors('email');
        $this->assertStringContainsString("Visit: Online consultation", $this->message([...$online, 'email' => 'test@example.com']));
    }

    public function test_empty_and_malformed_requests_return_to_the_form(): void
    {
        $this->post('/book-appointment', [])
            ->assertRedirect('/book-appointment#booking-form')
            ->assertSessionHasErrors(['place', 'treatment', 'date', 'time', 'name', 'phone', 'town']);

        $this->post('/book-appointment', $this->details(['place' => ['x'], 'date' => ['y'], 'time' => ['z']]))
            ->assertSessionHasErrors(['place', 'date', 'time']);
    }

    public function test_today_is_dropped_once_the_last_time_has_passed(): void
    {
        $this->assertSame('2027-01-06', Appointments::dates()[0]->toDateString());
        Carbon::setTestNow(Carbon::parse('2027-01-06 20:45', 'Asia/Kolkata'));
        $this->assertSame('2027-01-07', Appointments::dates()[0]->toDateString());
        $this->assertCount(14, Appointments::dates());
    }

    public function test_a_treatment_link_preselects_that_treatment(): void
    {
        $this->get(Clinic::bookingUrl('nail-diseases'))->assertSee('<option selected>Nail Diseases</option>', false);
        $this->get('/book-appointment?treatment[]=x')->assertOk();
    }
}
