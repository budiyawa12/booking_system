@extends('admin.master_layout')
@section('title', 'TimeSlot')

@section('content')

<div class="page-content">
    <div class="row">
        <div class="col-lg-10 stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h4 class="card-title">Time Slot</h4>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('time-slots.create') }}" class="btn btn-primary">Create TimeSlot</a>
                        </div>
                    </div>
                    <div class="table-responsive pt-3">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jam Awal</thss=>
                                    <th>jam Akhir</th>
                                    <th>Harga Umum</th>
                                    <th>harga Penghuni</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($slots as $key => $slot)
                                    <tr >
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $slot->name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</td>
                                        <td>Rp{{ number_format($slot->price_public) }}</td>
                                        <td>Rp{{ number_format($slot->price_resident) }}</td>                                        
                                        <td class="text-center">
                                            {{-- <a href="{{ route('booking.edit', $item->id) }}" class="btn btn-info btn-sm">Edit</a>--}}
                                            <a id="delete" href="{{ route('time-slots.destroy', $slot->id) }}" class="btn btn-danger btn-sm">Delete</a> 
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5">Belum ada slot waktu.</td></tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                    <div style="padding: 10px; float:right;">
                        {{-- {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!} --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection