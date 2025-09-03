@extends('admin.master_layout')
@section('title', 'Manage')

@section('content')

<div class="page-content">
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Users</a></li>
            <li class="breadcrumb-item active" aria-current="page">Users List</li>
        </ol>
    </nav>
    {{--
    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Users</a></li>
            <li class="breadcrumb-item active" aria-current="page">Users List</li>
        </ol>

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

    </nav>
    --}}


    <div class="row">
        <div class="col-lg-12 stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h4 class="card-title">Users List</h4>
                        {{-- <div class="d-flex align-items-center">
                            <a href="#" class="btn btn-primary">Create User</a>
                        </div> --}}
                    </div>
                    <div class="table-responsive pt-3">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Role</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Register</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $key => $user)
                                    <tr class="table-info text-dark">
                                        <td>{{ $key + $users->firstItem() }}</td>
                                        <td class="text-center">{{ $user->name }}</td>
                                        <td class="text-center">{{ $user->email }}</td>

                                        <td class="text-center">
                                            @if($user->role == '0')
                                            <span class="badge bg-primary" style="font-size: 0.8rem">Admin</span>
                                            @elseif($user->role == '1')
                                            <span class="badge bg-success" style="font-size: 0.8rem">User</span>
                                            @endif

                                        </td>
                                        <td class="text-center">
                                            @if($user->status == 1)
                                            <span class="badge bg-primary" style="font-size: 0.8rem">Resident</span>
                                            @else
                                            <span class="badge bg-danger" style="font-size: 0.8rem">Public</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ date('d-m-y', strtotime($user->created_at)) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('user.edit', $user->id) }}" class="btn btn-info btn-sm">Edit</a>
                                            <a id="delete" href="{{ route('user.delete', $user->id) }}" class="btn btn-danger btn-sm">Delete</a>
                                        </td>
                                    </tr>
                               @endforeach

                            </tbody>
                        </table>
                        <div class="mt-3">
                            {{ $users->links() }}
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>

@endsection