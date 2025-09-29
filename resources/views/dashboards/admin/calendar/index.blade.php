@extends('layouts.admin')

@section('title', 'Event Calendar')

@section('page-title', 'Event Calendar')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
<style>
    #calendar {
        background: transparent;
        padding: 15px;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .fc-event {
        cursor: pointer;
        transition: transform 0.2s;
    }

    .fc-event:hover {
        transform: scale(1.02);
    }

    .fc-header-toolbar {
        margin-bottom: 1.5em !important;
    }

    .event-detail-tooltip {
        max-width: 300px;
        background: var(--bs-card-bg, white);
        color: var(--bs-body-color, #333);
        padding: 10px;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        position: absolute;
        z-index: 9999;
        display: none;
        border: 1px solid var(--bs-border-color, rgba(0, 0, 0, 0.1));
    }

    .calendar-filters {
        background: transparent;
        padding: 15px;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
        border: 1px solid var(--bs-border-color, rgba(0, 0, 0, 0.1));
    }

    .status-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        margin-right: 15px;
    }

    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        margin-right: 5px;
    }

    /* Dark mode support for calendar */
    .fc {
        --fc-border-color: var(--bs-border-color, #ddd);
        --fc-page-bg-color: transparent;
        --fc-neutral-bg-color: var(--bs-tertiary-bg, rgba(0, 0, 0, 0.02));
        --fc-list-event-hover-bg-color: var(--bs-tertiary-bg, rgba(0, 0, 0, 0.04));
    }

    .fc-theme-standard td,
    .fc-theme-standard th,
    .fc-theme-standard .fc-scrollgrid {
        border-color: var(--fc-border-color) !important;
    }

    .fc-day-today {
        background-color: var(--bs-tertiary-bg, rgba(0, 0, 0, 0.02)) !important;
        position: relative;
    }

    /* Enhanced styling for today's date */
    .fc-day-today::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 2px solid var(--bs-primary, #0d6efd);
        box-sizing: border-box;
        pointer-events: none;
        z-index: 1;
    }

    /* Makes the date number for today more prominent */
    .fc-day-today .fc-daygrid-day-number {
        font-weight: bold;
        color: var(--bs-primary, #0d6efd) !important;
        background-color: var(--bs-tertiary-bg, rgba(0, 0, 0, 0.02));
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .fc-col-header,
    .fc-daygrid-body,
    .fc-scrollgrid-sync-inner {
        background-color: var(--fc-page-bg-color) !important;
    }

    .fc-col-header-cell-cushion,
    .fc-daygrid-day-number {
        color: var(--bs-body-color, inherit) !important;
    }

    /* Additional styles for better dark mode appearance */
    .fc-daygrid-day.fc-day-other {
        background-color: var(--bs-secondary-bg, rgba(0, 0, 0, 0.01)) !important;
        opacity: 0.8;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card" style="background-color: transparent;">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h4 class="card-title">Event Calendar</h4>
                                <p class="card-subtitle mb-2 text-muted">
                                    Calendar view of all events. Click on an event to edit.
                                </p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i> Create New Event
                                </a>
                            </div>
                        </div>

                        <div class="calendar-filters">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="status-legend">
                                        <div class="legend-item">
                                            <div class="legend-color" style="background-color: #0d6efd;"></div>
                                            <span>Upcoming</span>
                                        </div>
                                        <div class="legend-item">
                                            <div class="legend-color" style="background-color: #28a745;"></div>
                                            <span>Ongoing</span>
                                        </div>
                                        <div class="legend-item">
                                            <div class="legend-color" style="background-color: #dc3545;"></div>
                                            <span>Past</span>
                                        </div>
                                        <div class="legend-item">
                                            <div class="legend-color" style="background-color: #6c757d;"></div>
                                            <span>Inactive</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="calendar"></div>

                        <div class="event-detail-tooltip" id="event-tooltip"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        const eventTooltip = document.getElementById('event-tooltip');

        // Calendar initialization
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
            },
            themeSystem: 'bootstrap5',
            events: "{{ route('admin.calendar.events') }}",
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu',
                day: 'Hari',
                list: 'Daftar'
            },
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },
            eventClick: function(info) {
                window.location.href = info.event.url;
            },
            eventMouseEnter: function(info) {
                const event = info.event;
                const rect = info.el.getBoundingClientRect();

                // Create tooltip content
                let content = `
                    <h5>${event.title}</h5>
                    <p><strong>Location:</strong> ${event.extendedProps.location || 'Not specified'}</p>
                    <p><strong>Category:</strong> ${event.extendedProps.category || 'Not specified'}</p>
                    <p><strong>Status:</strong> ${event.extendedProps.isActive ? 'Active' : 'Inactive'}</p>
                `;

                if (event.extendedProps.maxParticipants > 0) {
                    content += `
                        <p><strong>Participants:</strong> 
                            ${event.extendedProps.currentParticipants}/${event.extendedProps.maxParticipants}
                        </p>
                    `;
                }

                // Display tooltip
                eventTooltip.innerHTML = content;
                eventTooltip.style.display = 'block';
                eventTooltip.style.left = rect.left + window.scrollX + 'px';
                eventTooltip.style.top = rect.bottom + window.scrollY + 10 + 'px';
            },
            eventMouseLeave: function() {
                eventTooltip.style.display = 'none';
            },
            editable: false, // Disable drag-and-drop (we have a separate edit screen)
            dayMaxEvents: true // allow "more" link when too many events
        });

        calendar.render();

        // Hide tooltip when clicking anywhere
        document.addEventListener('click', function() {
            eventTooltip.style.display = 'none';
        });
    });
</script>
@endsection