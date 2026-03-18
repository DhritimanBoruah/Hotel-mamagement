<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    private const STATUSES = [
        'pending',
        'confirmed',
        'checked_in',
        'checked_out',
        'cancelled',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');

        $bookings = Booking::with(['room', 'customer'])
            ->when($search, function ($query) use ($search) {
                $query->where('status', 'like', "%{$search}%")
                    ->orWhereDate('check_in', $search)
                    ->orWhereDate('check_out', $search)
                    ->orWhereHas('room', function ($roomQuery) use ($search) {
                        $roomQuery->where('number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%");
                    });
            })
            ->orderByDesc('check_in')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rooms = Room::orderBy('number')->get();
        $customers = Customer::orderBy('name')->get();

        return view('admin.bookings.create', compact('rooms', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        if (!$this->isRoomAvailable(
            $validated['room_id'],
            $validated['check_in'],
            $validated['check_out']
        )) {
            return back()
                ->withErrors(['room_id' => 'Room is already booked for the selected dates.'])
                ->withInput();
        }

        Booking::create($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $booking->load(['room', 'customer']);

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        $rooms = Room::orderBy('number')->get();
        $customers = Customer::orderBy('name')->get();

        return view('admin.bookings.edit', compact('booking', 'rooms', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'customer_id' => ['required', 'exists:customers,id'],
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        if (!$this->isRoomAvailable(
            $validated['room_id'],
            $validated['check_in'],
            $validated['check_out'],
            $booking->id
        )) {
            return back()
                ->withErrors(['room_id' => 'Room is already booked for the selected dates.'])
                ->withInput();
        }

        $booking->update($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }

    private function isRoomAvailable(
        int $roomId,
        string $checkIn,
        string $checkOut,
        ?int $ignoreBookingId = null
    ): bool {
        $start = Carbon::parse($checkIn)->toDateString();
        $end = Carbon::parse($checkOut)->toDateString();

        return !Booking::query()
            ->where('room_id', $roomId)
            ->where('status', '!=', 'cancelled')
            ->when($ignoreBookingId, function ($query) use ($ignoreBookingId) {
                $query->where('id', '!=', $ignoreBookingId);
            })
            ->where('check_in', '<', $end)
            ->where('check_out', '>', $start)
            ->exists();
    }
}
