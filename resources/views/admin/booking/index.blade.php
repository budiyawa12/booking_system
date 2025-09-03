@extends('admin.master_layout')
@section('title', 'Booking')

@section('content')

<div class="page-content">
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Booking</a></li>
            <li class="breadcrumb-item active" aria-current="page">Booking List</li>
        </ol>
    </nav>
{{--
        <div class="d-flex align-items-center">
            <a href="javascript:void(0)" class="btn btn-primary">
                Admin : {{ $TotalAdmin }}
            </a>&nbsp;&nbsp;

            <a href="javascript:void(0)" class="btn btn-success">
                Agent : {{ $TotalAgent }}
            </a>&nbsp;&nbsp;

            <a href="javascript:void(0)" class="btn btn-secondary">
                User : {{ $TotalUser }}
            </a>&nbsp;&nbsp;

            <a href="javascript:void(0)" class="btn btn-warning">
                Active : {{ $TotalActive }}
            </a>&nbsp;&nbsp;

            <a href="javascript:void(0)" class="btn btn-info">
                Inactive : {{ $TotalInactive }}
            </a>&nbsp;&nbsp;

            <a href="javascript:void(0)" class="btn btn-danger">
                Total : {{ $Total }}
            </a>
        </div>

    
--}}
    {{-- Search box start --}}
    {{-- <div class="row">
        <div class="col-lg-12 stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">
                        Searching 
                    </h6>
                    <form method="get" action="">
                        <div class="row">
                            <div class="col-sm-2">
                                <div class="mb-3">
                                    <label for="" class="form-label">Name</label>
                                    <input type="text" class="form-control" value="" name="name" placeholder="Enter name">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="mb-3">
                                    <label for="" class="form-label">Username</label>
                                    <input type="text" class="form-control" value="" name="username" placeholder="Enter username">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="mb-3">
                                    <label for="" class="form-label">Email</label>
                                    <input type="text" class="form-control" value="" name="email" placeholder="Enter email">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="mb-3">
                                    <label for="" class="form-label">Role</label>
                                    <select class="form-control" name="role">
                                        <option value="">Select Role</option>
                                        <option value="admin" {{ (Request()->role == 'admin') ? 'selected' : '' }}>Admin</option>
                                        <option value="agent" {{ (Request()->role == 'agent') ? 'selected' : '' }}>Agent</option>
                                        <option value="user" {{ (Request()->role == 'user') ? 'selected' : '' }}>User</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="mb-3">
                                    <label for="" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" value="{{ Request()->start_date }}" name="start_date" placeholder="Select Date">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="mb-3">
                                    <label for="" class="form-label">End Date</label>
                                    <input type="date" class="form-control" value="{{ Request()->end_date }}" name="end_date" placeholder="Select Date">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">search</button>
                        &nbsp&nbsp
                        <a href="{{ url('admin/users')}}" class="btn btn-danger">Reset</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <br> --}}

    <div class="row">
        <div class="col-lg-12 stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h4 class="card-title">Booking List</h4>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('booking.create') }}" class="btn btn-primary">Create Booking</a>
                        </div>
                    </div>
                    <div class="table-responsive pt-3">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th >Customer</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Jadwal</th>
                                    <th class="text-center">Biaya</th>
                                    <th class="text-center">Bukti Pembayaran</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking as $key => $item)
                                    <tr>
                                        <td>{{ $key + $booking->firstItem() }}</td>
                                        <td >{{ $item->user->name }}</td>
                                        <td class="text-center">{{ date('d-m-y', strtotime($item->date)) }}</td>
                                        <td class="text-center">
                                            @if (!empty($item->timeSlots) && $item->timeSlots->count())
                                                @foreach ($item->timeSlots as $slot)
                                                    <span class="badge bg-info text-dark py-1 px-2 rounded-lg" style="font-size: 0.8rem">
                                                        {{ $slot->name }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">Tidak ada slot</span>
                                            @endif
                                        </td>
                                        <td class="text-center">Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                           @if (!empty($item->payment))
                                                <a href="{{ asset('uploads/payments/' . $item->payment) }}" target="_blank">
                                                    <img src="{{ asset('uploads/payments/' . $item->payment) }}" alt="Bukti Pembayaran" 
                                                        style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;" 
                                                        title="Klik untuk melihat bukti pembayaran">
                                                </a>
                                            @else
                                                <span class="text-muted">Belum ada pembayaran</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($item->status == 'booked')
                                            <span class="badge bg-primary py-1" style="font-size: 0.8rem">Booked</span>
                                            @else
                                            <span class="badge bg-danger py-1" style="font-size: 0.8rem">Pending</span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center">
                                            <a href="{{ route('booking.edit', $item->id) }}" class="btn btn-info btn-sm">Edit</a>
                                            <a id="delete" href="{{ route('booking.delete', $item->id) }}" class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                               @endforeach

                            </tbody>
                        </table>
                        <div class="mt-3">
                            {{ $booking->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection