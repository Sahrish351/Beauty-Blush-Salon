@extends('layouts.admin')

@section('title', 'Clients - Admin')
@section('page-title', 'Client List')

@section('content')

<div class="content-card">
    <div class="content-card-header">
        <h5><i class="fas fa-users me-2" style="color:#c8506e;"></i>
            All Clients ({{ $clients->count() }})
        </h5>
    </div>

    @if($clients->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-users fa-3x mb-3" style="color:#ddd;"></i>
            <p style="color:#888;">No clients registered yet.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Appointments</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:38px; height:38px;
                                            background:linear-gradient(135deg,#c8506e,#8b2252);
                                            border-radius:50%; display:flex;
                                            align-items:center; justify-content:center;
                                            color:white; font-weight:700; font-size:0.9rem;">
                                    {{ strtoupper(substr($client->name, 0, 1)) }}
                                </div>
                                <strong>{{ $client->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone ?? '-' }}</td>
                        <td>
                            <span style="background:#fff0f3; color:#c8506e;
                                         padding:3px 10px; border-radius:20px;
                                         font-size:0.8rem; font-weight:600;">
                                {{ $client->appointments_count }}
                            </span>
                        </td>
                        <td style="font-size:0.82rem;">
                            {{ \Carbon\Carbon::parse($client->created_at)->format('M d, Y') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.clients.show', $client->id) }}"
                               class="btn btn-sm"
                               style="background:#eff6ff; color:#3b82f6;
                                      border-radius:6px; border:none;">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection