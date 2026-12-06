<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SipinjamFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_and_logout(): void
    {
        $this->post('/register', [
            'name' => 'Mahasiswa Uji',
            'email' => 'uji@kampus.ac.id',
            'role' => 'mahasiswa',
            'nim' => '24051130099',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'uji@kampus.ac.id',
            'role' => 'mahasiswa',
            'nim' => '24051130099',
        ]);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'uji@kampus.ac.id',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_role_protection_blocks_non_admin_from_managing_rooms(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($student)->get(route('rooms.create'))->assertForbidden();
        $this->actingAs($admin)->get(route('rooms.create'))->assertOk();

        $this->actingAs($admin)->post(route('rooms.store'), [
            'name' => 'Lab Multimedia',
            'capacity' => 30,
            'location' => 'Gedung B Lt. 2',
            'facilities' => 'PC, Proyektor',
            'is_available' => '1',
        ])->assertRedirect(route('rooms.index'));

        $this->assertDatabaseHas('rooms', [
            'name' => 'Lab Multimedia',
            'is_available' => true,
        ]);
    }

    public function test_booking_workflow_validation_conflict_and_approval_work(): void
    {
        Storage::fake('local');

        $student = User::factory()->create(['role' => 'mahasiswa', 'name' => 'Budi']);
        $otherStudent = User::factory()->create(['role' => 'dosen', 'name' => 'Dr. Sari']);
        $admin = User::factory()->create(['role' => 'admin']);

        $room = Room::create([
            'name' => 'Ruang Seminar A',
            'capacity' => 50,
            'location' => 'Gedung Utama',
            'facilities' => 'Proyektor, AC',
            'is_available' => true,
        ]);

        $date = now()->addDays(2)->toDateString();

        // Exceeds room capacity
        $this->actingAs($student)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'activity_name' => 'Seminar Besar',
            'booking_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'participants' => 100,
        ])->assertSessionHasErrors('participants');

        // Valid booking with PDF supporting document
        $pdf = UploadedFile::fake()->create('surat-izin.pdf', 200, 'application/pdf');
        $this->actingAs($student)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'activity_name' => 'Workshop Laravel',
            'booking_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'participants' => 35,
            'notes' => 'Butuh proyektor',
            'supporting_document' => $pdf,
        ])->assertRedirect(route('bookings.index'));

        $booking = Booking::firstOrFail();
        $this->assertSame('pending', $booking->status);
        $this->assertNotNull($booking->supporting_document_path);
        Storage::disk('local')->assertExists($booking->supporting_document_path);

        // Schedule conflict rejected
        $this->actingAs($otherStudent)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'activity_name' => 'Kuliah Tamu',
            'booking_date' => $date,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'participants' => 20,
        ])->assertSessionHasErrors('start_time');

        // Other user cannot view or download document
        $this->actingAs($otherStudent)->get(route('bookings.show', $booking))->assertForbidden();
        $this->actingAs($otherStudent)->get(route('bookings.document', $booking))->assertForbidden();

        // Owner can view detail & download document
        $this->actingAs($student)->get(route('bookings.show', $booking))->assertOk();
        $this->actingAs($student)->get(route('bookings.document', $booking))->assertOk();

        // Admin can approve
        $this->actingAs($admin)->patch(route('bookings.approve', $booking))->assertRedirect();
        $this->assertSame('approved', $booking->fresh()->status);
        $this->assertSame($admin->id, $booking->fresh()->reviewed_by);

        // Borrower can cancel approved booking; admin can reject another booking with reason
        $this->actingAs($student)->patch(route('bookings.cancel', $booking))->assertRedirect();
        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->cancelled_at);

        $secondDate = now()->addDays(3)->toDateString();
        $this->actingAs($otherStudent)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'activity_name' => 'Rapat Fakultas',
            'booking_date' => $secondDate,
            'start_time' => '13:00',
            'end_time' => '15:00',
            'participants' => 15,
        ])->assertRedirect(route('bookings.index'));

        $secondBooking = Booking::where('activity_name', 'Rapat Fakultas')->firstOrFail();
        $this->actingAs($admin)->patch(route('bookings.reject', $secondBooking), [
            'rejection_reason' => 'Ruangan sedang dipakai untuk perawatan AC.',
        ])->assertRedirect();

        $this->assertSame('rejected', $secondBooking->fresh()->status);
        $this->assertSame('Ruangan sedang dipakai untuk perawatan AC.', $secondBooking->fresh()->rejection_reason);
    }

    public function test_booking_rejects_supporting_documents_over_four_megabytes(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $room = Room::create([
            'name' => 'Ruang Uji',
            'capacity' => 30,
            'location' => 'Gedung Uji',
            'is_available' => true,
        ]);

        $this->actingAs($student)->post(route('bookings.store'), [
            'room_id' => $room->id,
            'activity_name' => 'Pengujian ukuran dokumen',
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'participants' => 10,
            'supporting_document' => UploadedFile::fake()->create('surat.pdf', 4097, 'application/pdf'),
        ])->assertSessionHasErrors('supporting_document');
    }

    public function test_profile_page_and_avatar_upload_validation_work(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)->get(route('profile.edit'))->assertOk();

        // Invalid document type rejected for avatar
        $badFile = UploadedFile::fake()->create('script.txt', 10, 'text/plain');
        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Diubah',
            'email' => $user->email,
            'avatar' => $badFile,
        ])->assertSessionHasErrors('avatar');

        // Minimal valid 1x1 PNG binary (does not require PHP GD extension)
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );
        $avatar = UploadedFile::fake()->createWithContent('avatar.png', $pngBytes);
        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Diubah',
            'email' => $user->email,
            'nim' => '24051130088',
            'prodi' => 'TI',
            'fakultas' => 'FT',
            'no_telp' => '08123456789',
            'avatar' => $avatar,
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('Nama Diubah', $user->name);
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_database_seeder_runs_idempotently(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@ruangkampus.test']);
        $this->assertDatabaseHas('users', ['email' => 'peminjam@ruangkampus.test']);
        $this->assertSame(3, Room::count());
    }
}
