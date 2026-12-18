<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Mail\RegistrationConfirmation;
use App\Models\Registration;
use App\Models\ScheduleActivity;
use App\Models\ScheduleAttendee;
use App\Models\ScheduleSlot;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegistrationController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $existing = $request->user()->registration;

        if ($existing) {
            return to_route('registrations.ticket', ['ticketCode' => $existing->ticket_code]);
        }

        return view('registrations.create', [
            'event' => config('event'),
            'ticket' => null,
            'slots' => ScheduleSlot::all()->keyBy('schedule_key'),
        ]);
    }

    public function mine(Request $request): RedirectResponse
    {
        $registration = $request->user()->registration;

        return $registration
            ? to_route('registrations.ticket', ['ticketCode' => $registration->ticket_code])
            : to_route('registrations.create');
    }

    public function ticket(Request $request, string $ticketCode): View
    {
        $registration = Registration::where('ticket_code', $ticketCode)->firstOrFail();

        abort_unless(
            $request->user()->isAdmin() || $registration->user_id === $request->user()->id,
            403,
        );

        return view('registrations.create', [
            'event' => config('event'),
            'ticket' => [
                'code' => $registration->ticket_code,
                'name' => $registration->name,
                'email' => $registration->email,
                'schedule' => $registration->schedule,
                'is_owner' => $registration->user_id === $request->user()->id,
            ],
            'slots' => collect(),
        ]);
    }

    public function store(RegistrationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->registration) {
            return to_route('registrations.ticket', ['ticketCode' => $user->registration->ticket_code]);
        }

        $data = $request->validated();
        $data['email'] = $user->email;
        $data['user_id'] = $user->id;
        $data['ticket_code'] = config('event.ticket_prefix').'-'.Str::upper(Str::random(8));

        try {
            $registration = $this->reserveSlotsAndRegister($data);
        } catch (UniqueConstraintViolationException) {
            return to_route('registrations.mine');
        }

        try {
            Mail::to($registration->email)->send(new RegistrationConfirmation($registration->only([
                'ticket_code', 'name', 'email', 'phone', 'gender', 'gender_other', 'schedule', 'notes',
            ])));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Registration confirmation email could not be sent.', [
                'email' => $registration->email,
                'exception' => $exception,
            ]);

            $this->releaseSlotsAndForget($registration);

            return back()
                ->withInput()
                ->withErrors(['email' => 'Pendaftaran belum selesai karena email konfirmasi gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

        return to_route('registrations.ticket', ['ticketCode' => $registration->ticket_code]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $registration = $request->user()->registration;

        abort_if($registration === null, 404);

        $this->releaseSlotsAndForget($registration);

        return to_route('registrations.create')->with('status', 'Pendaftaranmu sudah dibatalkan dan slotnya dikembalikan.');
    }

    /**
     * Take one seat in every chosen schedule and store the registration as a
     * single unit. Slot rows are locked in a fixed order so two people taking
     * the last seat can never both succeed and never deadlock each other.
     *
     * @param  array<string, mixed>  $data
     */
    private function reserveSlotsAndRegister(array $data): Registration
    {
        return DB::transaction(function () use ($data): Registration {
            $keys = $data['schedule'];

            $slots = ScheduleSlot::whereIn('schedule_key', $keys)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $full = $slots->first(fn (ScheduleSlot $slot): bool => $slot->remaining() < 1);

            if ($full !== null || $slots->count() !== count($keys)) {
                $title = config("event.schedules.{$full?->schedule_key}.title", 'salah satu kegiatan');

                throw ValidationException::withMessages([
                    'schedule' => "Maaf, kuota untuk \"{$title}\" sudah penuh. Pilih kegiatan lain.",
                ]);
            }

            ScheduleSlot::whereIn('id', $slots->modelKeys())->increment('registered_count');

            $registration = Registration::create($data);

            $displayName = ScheduleAttendee::shortName($registration->name);

            $registration->attendees()->createMany(
                collect($keys)->map(fn (string $key): array => [
                    'schedule_key' => $key,
                    'display_name' => $displayName,
                ])->all(),
            );

            ScheduleActivity::record(ScheduleActivity::REGISTERED, $registration, $keys);

            return $registration;
        });
    }

    private function releaseSlotsAndForget(Registration $registration): void
    {
        DB::transaction(function () use ($registration): void {
            ScheduleSlot::whereIn('schedule_key', $registration->schedule)
                ->orderBy('id')
                ->lockForUpdate()
                ->where('registered_count', '>', 0)
                ->decrement('registered_count');

            ScheduleActivity::record(ScheduleActivity::CANCELLED, $registration, $registration->schedule);

            $registration->delete();
        });
    }
}
