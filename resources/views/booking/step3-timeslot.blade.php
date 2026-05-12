@extends('layouts.app')
@section('title', 'Book Appointment - Date & Time')

@section('styles')
<style>
.booking-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #fdf2f5 0%, #fce4ec 50%, #fdf2f5 100%);
    padding-top: 80px;
}

.progress-wrapper {
    background: white;
    padding: 20px 0;
    box-shadow: 0 2px 15px rgba(200,80,110,0.08);
    position: sticky;
    top: 70px;
    z-index: 100;
}

.progress-steps {
    display: flex;
    justify-content: center;
    align-items: center;
}

.step-circle {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.85rem;
}

.step-circle.active { background: linear-gradient(135deg,#c8506e,#8b2252); color:white; box-shadow:0 4px 15px rgba(200,80,110,0.4); }
.step-circle.completed { background: #10b981; color: white; }
.step-circle.inactive { background: #f3f4f6; color: #aaa; border: 2px solid #e5e7eb; }
.step-text { font-size: 0.8rem; font-weight: 600; margin-left: 6px; }
.step-text.active { color: #c8506e; }
.step-text.completed { color: #10b981; }
.step-text.inactive { color: #aaa; }
.step-line { width: 50px; height: 2px; margin: 0 8px; border-radius: 2px; }
.step-line.completed { background: #10b981; }
.step-line.inactive { background: #e5e7eb; }

/* Calendar Card */
.calendar-card {
    background: white;
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 10px 40px rgba(200,80,110,0.1);
    max-width: 750px;
    margin: 0 auto;
}

/* Stylist Info */
.stylist-info-bar {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 2px solid #fce4ec;
}

.stylist-avatar {
    width: 55px; height: 55px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #f4a0b5;
}

.stylist-avatar-placeholder {
    width: 55px; height: 55px;
    border-radius: 50%;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: 1.2rem;
    border: 3px solid #f4a0b5;
}

/* Calendar Navigation */
.calendar-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.month-label {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a1a2e;
}

.nav-btn {
    width: 35px; height: 35px;
    border-radius: 50%;
    background: #fff0f3;
    border: none;
    color: #c8506e;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.3s;
    font-size: 0.9rem;
}

.nav-btn:hover { background: #c8506e; color: white; }

/* Week Days */
.week-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
    margin-bottom: 12px;
}

.week-day-header {
    text-align: center;
    font-size: 0.75rem;
    font-weight: 700;
    color: #aaa;
    text-transform: uppercase;
    padding: 5px 0;
}

/* Date Grid */
.date-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
    margin-bottom: 25px;
}

.date-cell {
    aspect-ratio: 1;
    border-radius: 12px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    border: 2px solid transparent;
    font-size: 0.875rem;
}

.date-cell.available {
    background: #f9fafb;
    color: #1a1a2e;
}

.date-cell.available:hover {
    background: #fff0f3;
    border-color: #f4a0b5;
}

.date-cell.active {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    box-shadow: 0 5px 15px rgba(200,80,110,0.3);
}

.date-cell.inactive {
    color: #ddd;
    cursor: not-allowed;
    background: transparent;
}

.date-cell.today {
    border-color: #c8506e;
    color: #c8506e;
    font-weight: 700;
}

.date-number { font-weight: 700; font-size: 0.9rem; }
.date-day { font-size: 0.65rem; color: inherit; opacity: 0.7; }

/* Time Slots */
.slots-section { margin-top: 10px; }

.slots-title {
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 15px;
    font-size: 0.95rem;
}

.slots-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 10px;
}

.slot-pill {
    padding: 10px 5px;
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    border: 2px solid #e5e7eb;
    background: white;
    font-size: 0.875rem;
    font-weight: 600;
    color: #555;
}

.slot-pill:hover {
    border-color: #c8506e;
    background: #fff0f3;
    color: #c8506e;
}

.slot-pill.selected {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border-color: transparent;
    box-shadow: 0 5px 15px rgba(200,80,110,0.3);
}

.slot-pill.booked {
    background: #f9fafb;
    color: #ddd;
    cursor: not-allowed;
    border-color: #f0f0f0;
    text-decoration: line-through;
}

.slot-time { display: block; }
.slot-end { font-size: 0.7rem; opacity: 0.7; }

.no-slots {
    text-align: center;
    padding: 25px;
    color: #aaa;
    font-size: 0.9rem;
}

/* Continue Bar */
.continue-bar {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    background: white;
    padding: 15px 30px;
    box-shadow: 0 -5px 25px rgba(200,80,110,0.12);
    display: none;
    z-index: 999;
    align-items: center;
    justify-content: space-between;
}

.continue-bar.show { display: flex; }

.continue-btn {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white; border: none;
    border-radius: 30px;
    padding: 13px 35px;
    font-weight: 700; font-size: 0.95rem;
    cursor: pointer; transition: all 0.3s;
    display: flex; align-items: center; gap: 8px;
}

.continue-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(200,80,110,0.4);
}
</style>
@endsection

@section('content')
<div class="booking-page">

    <!-- Progress -->
    <div class="progress-wrapper">
        <div class="container">
            <div class="progress-steps">
                <div class="d-flex align-items-center">
                    <div class="step-circle completed"><i class="fas fa-check"></i></div>
                    <span class="step-text completed ms-2">Service</span>
                </div>
                <div class="step-line completed"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle completed"><i class="fas fa-check"></i></div>
                    <span class="step-text completed ms-2">Stylist</span>
                </div>
                <div class="step-line completed"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle active">3</div>
                    <span class="step-text active ms-2">Date & Time</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle inactive">4</div>
                    <span class="step-text inactive ms-2">Confirm</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle inactive">5</div>
                    <span class="step-text inactive ms-2">Payment</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4" style="padding-bottom: 100px !important;">

        <div class="text-center mb-4">
            <h2 style="font-family:'Playfair Display',serif; font-size:1.8rem; color:#1a1a2e;">
                Select <span style="color:#c8506e;">Date & Time</span>
            </h2>
            <p style="color:#888; font-size:0.9rem;">
                Choose your preferred appointment slot
            </p>
        </div>

        <div class="calendar-card">

            <!-- Stylist Info -->
            @php
                $stylist = \App\Models\Stylist::find($booking['stylist_id']);
            @endphp

            <div class="stylist-info-bar">
                @if($stylist && $stylist->photo)
                    <img src="{{ asset('storage/' . $stylist->photo) }}"
                         class="stylist-avatar" alt="{{ $stylist->name }}">
                @else
                    <div class="stylist-avatar-placeholder">
                        {{ strtoupper(substr($booking['stylist_name'] ?? 'S', 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div style="font-weight:700; color:#1a1a2e;">
                        {{ $booking['service_name'] }}
                    </div>
                    <div style="font-size:0.82rem; color:#888;">
                        {{ $booking['duration'] }} min ·
                        Rs. {{ number_format($booking['service_price']) }}
                    </div>
                    <div style="font-size:0.82rem; color:#c8506e; font-weight:500;">
                        {{ $booking['stylist_name'] }} ·
                        {{ $stylist ? $stylist->experience_years : '5' }}+ years experience
                    </div>
                </div>
                <div class="ms-auto">
                    <a href="{{ route('booking.timeslot') }}"
                       style="color:#888; font-size:0.82rem; text-decoration:none;">
                        Back to Today
                    </a>
                </div>
            </div>

            @if($availableDates->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x mb-3" style="color:#ddd;"></i>
                    <p style="color:#888;">No available slots for this stylist.</p>
                    <a href="{{ route('booking.stylist') }}"
                       style="color:#c8506e; font-weight:600;">← Choose Another Stylist</a>
                </div>
            @else

                <!-- Calendar Navigation -->
                @php
                    $currentDate = request('date') ? \Carbon\Carbon::parse(request('date')) : now();
                    $monthStart  = $currentDate->copy()->startOfMonth();
                    $monthEnd    = $currentDate->copy()->endOfMonth();
                    $today       = now()->startOfDay();
                @endphp

                <div class="calendar-nav">
                    <button class="nav-btn" onclick="changeMonth(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="month-label">
                        {{ $currentDate->format('F Y') }}
                    </div>
                    <button class="nav-btn" onclick="changeMonth(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Week Day Headers -->
                <div class="week-days">
                    @foreach(['MON','TUE','WED','THU','FRI','SAT','SUN'] as $day)
                        <div class="week-day-header">{{ $day }}</div>
                    @endforeach
                </div>

                <!-- Date Grid -->
                <div class="date-grid">
                    @php
                        // Fill empty days before month start
                        $startDay = $monthStart->dayOfWeekIso; // 1=Mon, 7=Sun
                        $availableDatesArray = $availableDates->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))->toArray();
                    @endphp

                    @for($i = 1; $i < $startDay; $i++)
                        <div class="date-cell inactive"></div>
                    @endfor

                    @for($day = 1; $day <= $monthEnd->day; $day++)
                        @php
                            $date = $monthStart->copy()->setDay($day);
                            $dateStr = $date->format('Y-m-d');
                            $isAvailable = in_array($dateStr, $availableDatesArray);
                            $isToday = $date->isToday();
                            $isPast = $date->lt($today);
                            $isSelected = request('date') == $dateStr;
                        @endphp

                        @if($isAvailable && !$isPast)
                            <div class="date-cell available {{ $isSelected ? 'active' : '' }} {{ $isToday ? 'today' : '' }}"
                                 onclick="selectDate('{{ $dateStr }}')">
                                <span class="date-number">{{ $day }}</span>
                                <span class="date-day">{{ $date->format('D') }}</span>
                            </div>
                        @else
                            <div class="date-cell inactive">
                                <span class="date-number">{{ $day }}</span>
                            </div>
                        @endif
                    @endfor
                </div>

                <!-- Time Slots -->
                @if(request('date'))
                <form action="{{ route('booking.timeslot.post') }}" method="POST" id="slotForm">
                    @csrf
                    <input type="hidden" name="time_slot_id" id="selectedSlotId">

                    <div class="slots-section">
                        <div class="slots-title">
                            <i class="fas fa-clock me-2" style="color:#c8506e;"></i>
                            Available Times for
                            {{ \Carbon\Carbon::parse(request('date'))->format('l, M d') }}
                        </div>

                        @if($slots->isEmpty())
                            <div class="no-slots">
                                <i class="fas fa-clock fa-2x mb-2" style="color:#ddd; display:block;"></i>
                                No time slots available for this date.
                            </div>
                        @else
                            <div class="slots-grid">
                                @foreach($slots as $slot)
                                    @if($slot->is_booked)
                                        <div class="slot-pill booked">
                                            <span class="slot-time">
                                                {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }}
                                            </span>
                                            <span class="slot-end">Booked</span>
                                        </div>
                                    @else
                                        <div class="slot-pill"
                                             onclick="selectSlot({{ $slot->id }}, this)">
                                            <span class="slot-time">
                                                {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }}
                                            </span>
                                            <span class="slot-end">
                                                {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                                            </span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </form>
                @else
                    <div class="no-slots">
                        <i class="fas fa-hand-pointer fa-2x mb-2"
                           style="color:#f4a0b5; display:block;"></i>
                        Select a date above to see available time slots
                    </div>
                @endif

            @endif
        </div>
    </div>
</div>

<!-- Continue Bar -->
<div class="continue-bar" id="continueBar">
    <div style="display:flex; align-items:center; gap:12px;">
        <div style="width:45px; height:45px; background:#fff0f3; border-radius:12px;
                    display:flex; align-items:center; justify-content:center; color:#c8506e;">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div>
            <div style="font-size:0.75rem; color:#888;">Selected Slot</div>
            <div style="font-weight:700; color:#1a1a2e;" id="selectedSlotInfo">-</div>
        </div>
    </div>
    <button class="continue-btn" onclick="submitForm()">
        Next: Confirm
        <i class="fas fa-arrow-right"></i>
    </button>
</div>

@endsection

@section('scripts')
<script>
function selectDate(date) {
    window.location.href = '{{ route("booking.timeslot") }}?date=' + date;
}

function changeMonth(direction) {
    @php
        $currentMonth = request('date')
            ? \Carbon\Carbon::parse(request('date'))
            : now();
    @endphp
    const current = new Date('{{ $currentMonth->format("Y-m-d") }}');
    current.setMonth(current.getMonth() + direction);
    const year  = current.getFullYear();
    const month = String(current.getMonth() + 1).padStart(2, '0');
    window.location.href = '{{ route("booking.timeslot") }}?date=' + year + '-' + month + '-01';
}

function selectSlot(id, pill) {
    document.querySelectorAll('.slot-pill:not(.booked)').forEach(p => p.classList.remove('selected'));
    pill.classList.add('selected');
    document.getElementById('selectedSlotId').value = id;

    const time = pill.querySelector('.slot-time').textContent.trim();
    document.getElementById('selectedSlotInfo').textContent =
        '{{ request("date") ? \Carbon\Carbon::parse(request("date"))->format("M d") : "" }} at ' + time;

    document.getElementById('continueBar').classList.add('show');
}

function submitForm() {
    if (!document.getElementById('selectedSlotId').value) {
        alert('Please select a time slot!');
        return;
    }
    document.getElementById('slotForm').submit();
}
</script>
@endsection