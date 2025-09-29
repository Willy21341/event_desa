<div id="sidebar">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="{{ route('admin.profile.show') }}" class="d-flex align-items-center text-decoration-none p-2 rounded" title="View Profile">
                        <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background-color: #435ebe;">
                            <i class="bi-person-fill text-white" style="font-size: 1.2rem;"></i>
                        </div>
                        <div class="ms-3">
                            <div class="fw-semibold text-success" style="font-size: 0.9rem; line-height: 1.2;">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.7rem; line-height: 1;">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div>
                        </div>
                    </a>
                </div>
                <div class="theme-toggle d-flex gap-2 align-items-center mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        aria-hidden="true" role="img" class="iconify iconify--system-uicons" width="20" height="20"
                        preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                        <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                opacity=".3"></path>
                            <g transform="translate(-210 -1)">
                                <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                <circle cx="220.5" cy="11.5" r="4"></circle>
                                <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                            </g>
                        </g>
                    </svg>
                    <div class="form-check form-switch fs-6">
                        <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                        <label class="form-check-label"></label>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        aria-hidden="true" role="img" class="iconify iconify--mdi" width="20" height="20"
                        preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                        </path>
                    </svg>
                </div>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('admin.calendar') ? 'active' : '' }}">
                    <a href="{{ route('admin.calendar') }}" class="sidebar-link">
                        <i class="bi bi-calendar2-week-fill"></i>
                        <span>Event Calendar</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-calendar-event-fill"></i>
                        <span>Event Management</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item {{ request()->routeIs('admin.events.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.events.index') }}">All Events</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.events.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.events.create') }}">Create Event</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.video-contest.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.video-contest.index') }}" class="sidebar-link">
                        <i class="bi bi-play-btn-fill"></i>
                        <span>Video Contest</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub {{ request()->routeIs('admin.tickets.*') || request()->routeIs('admin.ticket-bookings.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-ticket-perforated-fill"></i>
                        <span>Ticket Management</span>
                    </a>
                    <ul class="submenu">
                        <li
                            class="submenu-item {{ request()->routeIs('admin.tickets.index') && !request()->has('event_id') ? 'active' : '' }}">
                            <a href="{{ route('admin.tickets.index') }}">All Tickets</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.tickets.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.tickets.create') }}">Create Ticket</a>
                        </li>
                        <li
                            class="submenu-item {{ request()->routeIs('admin.ticket-bookings.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.ticket-bookings.index') }}">Ticket Bookings</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.ticket-bookings.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.ticket-bookings.create') }}">Create Ticket Booking</a>
                        </li>
                    </ul>
                </li>
                <li
                    class="sidebar-item has-sub {{ request()->routeIs('admin.form-templates.*') || request()->routeIs('admin.form-fields.*') || request()->routeIs('admin.form-responses.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-file-earmark-text-fill"></i>
                        <span>Forms Management</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item {{ request()->routeIs('admin.form-templates.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.form-templates.index') }}">Form Templates</a>
                        </li>
                        <li
                            class="submenu-item {{ request()->routeIs('admin.form-templates.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.form-templates.create') }}">Create Form Template</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.form-responses.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.form-responses.index') }}">Form Responses</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.form-responses.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.form-responses.create') }}">Create Form Response</a>
                        </li>
                    </ul>
                </li>

                <li
                    class="sidebar-item has-sub {{ request()->routeIs('admin.stands.*') || request()->routeIs('admin.stand-bookings.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-shop"></i>
                        <span>Stand Management</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item {{ request()->routeIs('admin.stands.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.stands.index') }}">All Stands</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.stands.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.stands.create') }}">Create Stand</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.stand-bookings.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.stand-bookings.index') }}">Stand Bookings</a>
                        </li>
                        <li
                            class="submenu-item {{ request()->routeIs('admin.stand-bookings.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.stand-bookings.create') }}">Create Booking</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-item has-sub {{ request()->routeIs('admin.qr-scanner.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-qr-code-scan"></i>
                        <span>QR Scanners</span>
                    </a>
                    <ul class="submenu">
                        <li
                            class="submenu-item {{ request()->routeIs('admin.qr-scanner.ticket-scanner') ? 'active' : '' }}">
                            <a href="{{ route('admin.qr-scanner.ticket-scanner') }}">Ticket Scanner</a>
                        </li>
                        <li
                            class="submenu-item {{ request()->routeIs('admin.qr-scanner.form-scanner') ? 'active' : '' }}">
                            <a href="{{ route('admin.qr-scanner.form-scanner') }}">Form Scanner</a>
                        </li>
                        <li
                            class="submenu-item {{ request()->routeIs('admin.qr-scanner.stand-scanner') ? 'active' : '' }}">
                            <a href="{{ route('admin.qr-scanner.stand-scanner') }}">Stand Scanner</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item {{ request()->routeIs('admin.whatsapp.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.whatsapp.index') }}" class="sidebar-link">
                        <i class="bi bi-whatsapp text-success"></i>
                        <span>WhatsApp Management</span>
                    </a>
                </li>

                <li class="sidebar-item has-sub {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-bar-chart-fill"></i>
                        <span>Reports</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item {{ request()->routeIs('admin.reports.tickets') ? 'active' : '' }}">
                            <a href="{{ route('admin.reports.tickets') }}">Ticket Sales</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.reports.forms') ? 'active' : '' }}">
                            <a href="{{ route('admin.reports.forms') }}">Form Registrations</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.reports.stands') ? 'active' : '' }}">
                            <a href="{{ route('admin.reports.stands') }}">Stand Bookings</a>
                        </li>
                    </ul>
                </li>

                <!-- Super Admin Only Menu -->
                @if(auth()->user() && auth()->user()->role === 'super_admin')
                <li class="sidebar-item has-sub {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link">
                        <i class="bi bi-people-fill"></i>
                        <span>User Management</span>
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.users.index') }}">Daftar User</a>
                        </li>
                        <li class="submenu-item {{ request()->routeIs('admin.users.create') ? 'active' : '' }}">
                            <a href="{{ route('admin.users.create') }}">Tambah User</a>
                        </li>
                    </ul>
                </li>
                @endif

                <li class="sidebar-title">Account</li>

                <li class="sidebar-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.profile.show') }}" class="sidebar-link">
                        <i class="bi bi-person-circle"></i>
                        <span>Profile</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ url('/') }}" class="sidebar-link">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Back to Site</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="#" class="sidebar-link"
                        onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </a>
                    <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>