@extends('layouts.admin')

@section('title', 'Time Slots - Admin')
@section('page-title', 'Manage Time Slots')

@section('content')

<div class="row">
    <!-- Add Time Slot -->
    <div class="col-lg-4 mb-4">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-plus me-2" style="color:#c8506e;"></i>Add Time Slot</h5>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.timeslots.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Stylist *</label>
                        <select name="stylist_id" class="form-select" required>
                            <option value="">Choose Stylist</option>
                            @foreach($stylists as $stylist)
                                <option value="{{ $stylist->id }}">{{ $stylist->name }}</option>
                            @endforeach
                        </select>
                        @if($stylists->isEmpty())
                            <small class="text-danger">
                                No stylists found.
                                <a href="{{ route('admin.stylists.create') }}">Add stylist first</a>
                            </small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Date *</label>
                        <input type="date" name="date" class="form-control"
                               min="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Start Time *</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">End Time *</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>

                    <!-- Quick Time Buttons -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Quick Times</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['09:00','10:00','11:00','12:00','14:00','15:00','16:00','17:00'] as $time)
                                <button type="button"
                                        onclick="setTime('{{ $time }}')"
                                        style="background:#fff0f3; color:#c8506e; border:1px solid #f4a0b5;
                                               border-radius:6px; padding:4px 10px; font-size:0.8rem;
                                               cursor:pointer; transition:all 0.2s;"
                                        onmouseover="this.style.background='#c8506e';this.style.color='white'"
                                        onmouseout="this.style.background='#fff0f3';this.style.color='#c8506e'">
                                    {{ $time }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn w-100"
                            style="background: linear-gradient(135deg, #c8506e, #8b2252);
                                   color:white; border-radius:10px; padding:11px; font-weight:600;">
                        <i class="fas fa-plus me-2"></i>Add Time Slot
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Time Slots List -->
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-clock me-2" style="color:#c8506e;"></i>
                    Upcoming Time Slots ({{ $timeSlots->count() }})
                </h5>
            </div>

            @if($timeSlots->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-clock fa-3x mb-3" style="color:#ddd;"></i>
                    <p style="color:#888;">No time slots added yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Stylist</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($timeSlots as $slot)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $slot->stylist->name ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($slot->date)->format('M d, Y') }}
                                    <div style="font-size:0.78rem; color:#888;">
                                        {{ \Carbon\Carbon::parse($slot->date)->format('l') }}
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }}</td>
                                <td>{{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}</td>
                                <td>
                                    @if($slot->is_booked)
                                        <span class="status-badge badge-cancelled">Booked</span>
                                    @else
                                        <span class="status-badge badge-approved">Available</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$slot->is_booked)
                                        <form action="{{ route('admin.timeslots.destroy', $slot->id) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete this slot?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm"
                                                    style="background:#fee2e2; color:#dc2626;
                                                           border-radius:6px; border:none;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span style="color:#888; font-size:0.8rem;">Cannot delete</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function setTime(time) {
    document.querySelector('input[name="start_time"]').value = time;
    // Auto set end time 1 hour later
    const [h, m] = time.split(':');
    const endHour = String(parseInt(h) + 1).padStart(2, '0');
    document.querySelector('input[name="end_time"]').value = endHour + ':' + m;
}
</script>
@endsection