<nav class="navbar">
    <a href="#" class="sidebar-toggler">
        <i data-feather="menu"></i>
    </a>
    <div class="navbar-content">
        {{-- <form id="logout-form" method="post" action="" class="search-form">
            @csrf
            <div class="input-group">
                <div class="input-group-text">
                    <i data-feather="search"></i>
                </div>
                <input type="text" class="form-control" id="navbarForm" placeholder="Search here...">
            </div>
        </form> --}}
        <ul class="navbar-nav">
            {{-- notifikasi --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i data-feather="bell"></i>
                    @php
                        $unreadCount = auth()->user()->unreadNotifications->count();
                    @endphp

                    @if($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                            {{ $unreadCount }}
                        </span>
                    @endif
                    {{-- @if(auth()->user()->unreadNotifications->count() > 0)
                        <div class="indicator">
                            <div class="circle"></div>
                        </div>
                    @endif --}}
                </a>
                <div class="dropdown-menu p-0" aria-labelledby="notificationDropdown">
                    <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                        <p>{{ auth()->user()->unreadNotifications->count() }} New Notifications</p>
                        <a href="{{ route('notifications.clear') }}" class="text-muted">Clear all</a>
                    </div>

                    <div class="p-1">
                        @forelse(auth()->user()->unreadNotifications as $notif)
                            @php
                                // cek tipe notifikasi
                                $isBooking   = isset($notif->data['booking_id']);
                                $isPayment   = isset($notif->data['payment']);
                                $link        = $isBooking
                                                ? route('booking.manage', $notif->data['booking_id'])
                                                : route('user.manage', $notif->data['user_id']);

                                if ($isPayment) {
                                    $icon = 'credit-card'; // ikon pembayaran
                                    $bg   = 'bg-primary';     // warna khusus pembayaran
                                } elseif ($isBooking) {
                                    $icon = 'calendar';    // ikon booking
                                    $bg   = 'bg-primary';
                                } else {
                                    $icon = 'user-plus';   // default user baru
                                    $bg   = 'bg-primary';
                                }
                            @endphp

                            <a href="{{ $link }}" class="dropdown-item d-flex align-items-center py-2">
                                <div class="wd-30 ht-30 d-flex align-items-center justify-content-center {{ $bg }} rounded-circle me-3">
                                    <i class="icon-sm text-white" data-feather="{{ $icon }}"></i>
                                </div>
                                <div class="flex-grow-1 me-2">
                                    <p>{{ $notif->data['message'] }}</p>
                                    <p class="tx-12 text-muted">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-center text-muted my-2">No new notifications</p>
                        @endforelse
                    </div>

                    <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                        <a href="{{ route('notifications.index') }}">View all</a>
                    </div>
                </div>
            </li>
            {{-- user --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="thumbnail rounded-circle" style="width: 40px"
                        src="{{ (!empty(Auth::user()->image)) ? url('uploads/users/'.Auth::user()->image) : url('uploads/no_image.jpg') }}" 
                        alt="profile">
                </a>
                <div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
                    <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
                        <div class="mb-3">
                            <img class="thumbnail rounded-circle" style="width: 80px"
                        src="{{ (!empty(Auth::user()->image)) ? url('uploads/users/'.Auth::user()->image) : url('uploads/no_image.jpg') }}" 
                        alt="profile">

                        </div>
                        <div class="text-center">
                            <p class="tx-16 fw-bolder text-gray-300">{{Auth::user()->name}}</p>
                            <p class="tx-12 text-muted ">{{Auth::user()->email}}</p>
                        </div>
                    </div>
                    <ul class="list-unstyled p-1">
                        <li class="dropdown-item py-2">
                            <a href="" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="user"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li class="dropdown-item py-2">
                            <a href="" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="edit"></i>
                                <span>Edit Profile</span>
                            </a>
                        </li>

                        <li class="dropdown-item py-2">
                            <a href="{{ route('log_out') }}" class="text-body ms-0">
                                <i class="me-2 icon-md" data-feather="log-out"></i>
                                <span>Log Out</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</nav>