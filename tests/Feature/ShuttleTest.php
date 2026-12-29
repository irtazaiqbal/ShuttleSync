<?php

namespace Tests\Feature;

use App\Mail\LoginOtpMail;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ShuttleTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'user', bool $verified = true): User
    {
        $user = User::factory()->make();
        $user->role = $role;
        $user->is_verified = $verified;
        $user->save();

        return $user;
    }

    private function bus(int $seats = 2, string $number = 'SB-1'): Bus
    {
        $driver = Driver::firstOrCreate(['license_number' => 'L1'], ['name' => 'Driver One', 'phone' => '1']);

        return Bus::create(['bus_number' => $number, 'route' => 'A to B', 'driver_id' => $driver->id,
            'total_seats' => $seats, 'available_seats' => $seats, 'departure_time' => '08:00']);
    }

    public function test_register_verify_and_sign_in(): void
    {
        Mail::fake();
        $this->post('/register', ['name' => 'Ali', 'email' => 'a@example.com', 'password' => 'password1'])
            ->assertRedirect('/verify-otp');

        $otp = null;
        Mail::assertSent(LoginOtpMail::class, function ($mail) use (&$otp) {
            $otp = $mail->otp;

            return true;
        });

        $login = ['email' => 'a@example.com', 'password' => 'password1'];
        $this->post('/login', $login)->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/verify-otp', ['otp' => $otp === '111111' ? '222222' : '111111'])->assertSessionHasErrors('otp');
        $this->post('/verify-otp', ['otp' => $otp])->assertRedirect('/login');
        $this->post('/login', $login)->assertRedirect('/user/dashboard');
        $this->assertAuthenticated();
    }

    public function test_otp_locks_after_five_wrong_tries(): void
    {
        Mail::fake();
        $this->post('/register', ['name' => 'Ali', 'email' => 'a@example.com', 'password' => 'password1']);
        $otp = null;
        Mail::assertSent(LoginOtpMail::class, function ($mail) use (&$otp) {
            $otp = $mail->otp;

            return true;
        });
        foreach (range(1, 5) as $_) {
            $this->post('/verify-otp', ['otp' => $otp === '111111' ? '222222' : '111111']);
        }
        $this->post('/verify-otp', ['otp' => $otp])->assertRedirect('/register');
    }

    public function test_admin_pages_are_closed_to_others(): void
    {
        $bus = $this->bus();
        foreach (['/admin/dashboard', '/admin/buses', '/admin/drivers', '/admin/bookings'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->delete("/admin/buses/{$bus->id}")->assertRedirect('/login');

        $this->actingAs($this->user());
        $this->get('/admin/buses')->assertForbidden();
        $this->delete("/admin/buses/{$bus->id}")->assertForbidden();
        $this->assertModelExists($bus);
    }

    public function test_every_page_renders(): void
    {
        $bus = $this->bus();
        $student = $this->user();
        foreach ([Booking::PENDING, Booking::APPROVED, Booking::REJECTED] as $i => $status) {
            Booking::create(['user_id' => $student->id, 'bus_id' => $this->bus(2, "SB-x$i")->id,
                'status' => $status, 'booking_date' => now()]);
        }
        foreach (['/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->actingAs($student);
        $this->get('/user/dashboard')->assertOk()->assertSee('Pending approval')->assertSee('Seat approved');
        $this->get('/my-bookings')->assertOk()->assertSee('Rejected');

        $this->actingAs($this->user('admin'));
        foreach (['/admin/dashboard', '/admin/buses', '/admin/buses/create', "/admin/buses/{$bus->id}/edit",
            '/admin/drivers', '/admin/drivers/create', "/admin/drivers/{$bus->driver_id}/edit",
            '/admin/bookings', '/admin/approvedbookings'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_booking_lifecycle_keeps_seat_count_right(): void
    {
        $bus = $this->bus(1);
        [$first, $second, $admin] = [$this->user(), $this->user(), $this->user('admin')];

        $this->actingAs($first)->post("/book-bus/{$bus->id}")->assertSessionHas('success');
        $this->post("/book-bus/{$bus->id}")->assertSessionHas('error');
        $this->actingAs($second)->post("/book-bus/{$bus->id}")->assertSessionHas('success');
        [$a, $b] = Booking::orderBy('id')->get();

        $this->actingAs($admin)->post("/admin/bookings/{$a->id}/approve")->assertSessionHas('success');
        $this->post("/admin/bookings/{$a->id}/approve")->assertSessionHas('error');
        $this->post("/admin/bookings/{$b->id}/approve")->assertSessionHas('error');
        $this->assertSame(0, $bus->fresh()->available_seats);

        $this->actingAs($second)->delete("/my-bookings/{$a->id}")->assertForbidden();
        $this->actingAs($first)->delete("/my-bookings/{$a->id}")->assertSessionHas('success');
        $this->assertSame(1, $bus->fresh()->available_seats);

        $this->actingAs($admin)->post("/admin/bookings/{$b->id}/reject");
        $this->assertSame(Booking::REJECTED, $b->fresh()->status);
        $this->actingAs($second)->post("/book-bus/{$bus->id}")->assertSessionHas('success');
    }

    public function test_changing_seats_respects_bookings(): void
    {
        $bus = $this->bus(5);
        $bus->update(['available_seats' => 2]);
        $form = ['bus_number' => 'SB-1', 'route' => 'A to B', 'driver_id' => $bus->driver_id, 'departure_time' => '09:15'];
        $this->actingAs($this->user('admin'));

        $this->put("/admin/buses/{$bus->id}", $form + ['total_seats' => 10])->assertRedirect('/admin/buses');
        $this->assertSame(7, $bus->fresh()->available_seats);
        $this->put("/admin/buses/{$bus->id}", $form + ['total_seats' => 2])->assertSessionHasErrors('total_seats');
    }

    public function test_driver_crud(): void
    {
        $this->actingAs($this->user('admin'));
        $data = ['name' => 'Sara', 'license_number' => 'X9', 'phone' => '123'];
        $this->post('/admin/drivers', $data)->assertRedirect('/admin/drivers');
        $this->post('/admin/drivers', $data)->assertSessionHasErrors('license_number');
        $driver = Driver::first();
        $this->put("/admin/drivers/{$driver->id}", ['name' => 'Sara K'] + $data);
        $this->assertSame('Sara K', $driver->fresh()->name);
        $this->delete("/admin/drivers/{$driver->id}");
        $this->assertModelMissing($driver);
    }
}
