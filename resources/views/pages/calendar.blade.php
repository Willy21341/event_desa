@extends('layouts.app')

@section('title', 'Event Calendar')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
<style>
    .fc-event {
        cursor: pointer;
        transition: transform 0.2s;
    }

    .fc-event:hover {
        transform: scale(1.02);
    }

    .fc-header-toolbar {
        margin-bottom: 1.5em !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 5px 0 !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
    }

    /* Improved button container styling with consistent spacing */
    .fc-toolbar-chunk {
        display: flex !important;
        align-items: center !important;
        gap: 5px !important;
        padding: 3px !important;
    }

    /* Special styling for the right button group */
    .fc-toolbar-chunk:last-child {
        border-radius: 4px !important;
        overflow: hidden !important;
    }

    /* Make button groups look more cohesive */
    .fc-button-group {
        display: flex !important;
        border-radius: 4px !important;
        overflow: hidden !important;
    }

    /* Remove double borders between buttons in a group */
    .fc-button-group .fc-button:not(:first-child) {
        border-left-width: 0 !important;
    }

    /* Special corner radii for button groups */
    .fc-button-group .fc-button:first-child {
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .fc-button-group .fc-button:last-child {
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }

    .fc-button-group .fc-button:not(:first-child):not(:last-child) {
        border-radius: 0 !important;
    }

    /* Improved navigation button styling with consistent width and spacing */
    .fc-prev-button,
    .fc-next-button,
    .fc-today-button,
    .fc-dayGridMonth-button,
    .fc-timeGridWeek-button,
    .fc-listMonth-button {
        padding: 6px 12px !important;
        min-width: 80px !important;
        min-height: 38px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 4px !important;
        margin: 0 3px !important;
        color: white !important;
        font-weight: bold !important;
        text-align: center !important;
        text-transform: capitalize !important;
    }

    /* Special sizing for prev/next buttons */
    .fc-prev-button,
    .fc-next-button {
        min-width: 60px !important;
    }

    .fc-button-primary {
        background-color: #5A8DEE !important;
        border-color: #5A8DEE !important;
        color: white !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: inline-block !important;
        box-shadow: 0 2px 4px rgba(90, 141, 238, 0.4) !important;
        font-size: 0.9rem !important;
        letter-spacing: 0.3px !important;
        transition: all 0.2s ease-in-out !important;
    }

    .fc-button-primary:hover {
        background-color: #477BE3 !important;
        border-color: #477BE3 !important;
        color: white !important;
        box-shadow: 0 4px 8px rgba(90, 141, 238, 0.5) !important;
        transform: translateY(-1px) !important;
    }

    .fc-button-primary:active {
        transform: translateY(0) !important;
        box-shadow: 0 2px 4px rgba(90, 141, 238, 0.4) !important;
    }

    .fc-button-primary:disabled {
        background-color: #8998d8 !important;
        border-color: #8998d8 !important;
        opacity: 0.65 !important;
    }

    /* Style for active state buttons */
    .fc-button-active {
        background-color: #3A6CD1 !important;
        border-color: #3A6CD1 !important;
        box-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125) !important;
        font-weight: bold !important;
    }

    /* Make next/prev icons visible - enhanced for better visibility */
    .fc-icon {
        color: white !important;
        font-weight: bold !important;
        font-size: 1.25em !important;
        visibility: visible !important;
        display: inline-block !important;
        width: 100% !important;
        height: 100% !important;
        line-height: 1 !important;
        text-align: center !important;
        vertical-align: middle !important;
        opacity: 1 !important;
        filter: none !important;
        position: static !important;
    }

    .fc-daygrid-day.fc-day-today {
        background-color: rgba(67, 94, 190, 0.1) !important;
        position: relative !important;
    }

    /* Enhanced styling for today's date */
    .fc-daygrid-day.fc-day-today::after {
        content: '' !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        border: 2px solid #5A8DEE !important;
        box-sizing: border-box !important;
        pointer-events: none !important;
        z-index: 1 !important;
    }

    /* Makes the date number for today more prominent */
    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        font-weight: bold !important;
        color: #5A8DEE !important;
        background-color: rgba(90, 141, 238, 0.1) !important;
        border-radius: 50% !important;
        width: 30px !important;
        height: 30px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    /* Override any external CSS that might hide the buttons - enhanced for better visibility */
    .fc .fc-button {
        position: relative !important;
        opacity: 1 !important;
        z-index: 10 !important;
        overflow: visible !important;
        transform: none !important;
        pointer-events: auto !important;
        margin: 0 2px !important;
        padding: 0.4em 0.65em !important;
        border-width: 1px !important;
        border-style: solid !important;
        font-size: 1em !important;
        line-height: 1.5 !important;
        transition: background-color 0.2s !important;
        color: white !important;
        font-weight: 500 !important;
        text-transform: none !important;
        letter-spacing: normal !important;
    }

    /* Fix for left container to ensure buttons are visible */
    .fc .fc-toolbar-chunk:first-child {
        display: flex !important;
        align-items: center !important;
        gap: 5px !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Remove icon styling since we'll use text buttons */
    .fc .fc-icon-chevron-left:before,
    .fc .fc-icon-chevron-right:before {
        display: none !important;
    }

    .event-tooltip {
        max-width: 300px;
        padding: 10px;
        border-radius: 5px;
        background: white;
        color: #333;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        z-index: 9999;
    }

    .event-tooltip h5 {
        margin-bottom: 5px;
    }

    .event-tooltip p {
        margin-bottom: 5px;
        font-size: 0.9em;
    }

    .calendar-section {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin-bottom: 30px;
    }

    .calendar-header {
        margin-bottom: 20px;
    }

    .calendar-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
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

    .calendar-legend h5 {
        margin-bottom: 5px;
    }

    .calendar-legend p {
        margin-bottom: 5px;
        font-size: 0.9em;
    }

    /* Responsive styling for the calendar toolbar */
    @media (max-width: 768px) {
        .fc-header-toolbar {
            flex-direction: column !important;
            align-items: stretch !important;
        }

        .fc-toolbar-chunk {
            justify-content: center !important;
            margin-bottom: 8px !important;
        }

        .fc-prev-button,
        .fc-next-button,
        .fc-today-button {
            min-width: 40px !important;
            padding: 6px 8px !important;
        }

        .fc-dayGridMonth-button,
        .fc-timeGridWeek-button,
        .fc-listMonth-button {
            padding: 6px 8px !important;
            min-width: auto !important;
            font-size: 0.85rem !important;
        }
    }
</style>
@endsection

@section('content')
<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12">
            <div class="calendar-section">
                <div class="calendar-header">
                    <h2>Event Calendar</h2>
                    <p>Lihat semua event desa dalam tampilan kalender</p>
                </div>

                <div id="calendar"></div>

                <div class="calendar-legend mt-4">
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #4CAF50;"></div>
                        <span>Festival/Budaya</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #2196F3;"></div>
                        <span>Bazaar/Pasar</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #9C27B0;"></div>
                        <span>Concert/Pertunjukan</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #FF9800;"></div>
                        <span>Exhibition/Pameran</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #795548;"></div>
                        <span>Conference/Seminar</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #607D8B;"></div>
                        <span>Workshop/Pelatihan</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #F44336;"></div>
                        <span>Sports/Kompetisi</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #009688;"></div>
                        <span>Community/Kegiatan Sosial</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #3788d8;"></div>
                        <span>Kategori Lainnya</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Detail Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalLabel">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 id="eventTitle"></h4>
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-calendar-date me-2"></i>
                    <span id="eventDate"></span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-geo-alt me-2"></i>
                    <span id="eventLocation"></span>
                </div>
                <p id="eventDescription" class="mt-3"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-bs-toggle="modal">Close</button>
                <a href="#" class="btn btn-primary" id="viewEventBtn">View Event</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize FullCalendar
        const calendarEl = document.getElementById('calendar');
        const eventModalEl = document.getElementById('eventModal');
        const modal = new bootstrap.Modal(eventModalEl);

        // Add event listeners for the close buttons
        const closeButtons = document.querySelectorAll('[data-bs-dismiss="modal"]');
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                modal.hide();
            });
        });

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            buttonText: {
                prev: 'Prev',
                next: 'Next',
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu',
                list: 'Daftar'
            },
            themeSystem: 'bootstrap5',
            events: "{{ route('calendar.events') }}",
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },
            eventClick: function(info) {
                info.jsEvent.preventDefault();

                const event = info.event;
                const startDate = new Date(event.start);
                const endDate = new Date(event.end || event.start);

                // Format the date range
                const dateOptions = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                let dateStr = startDate.toLocaleDateString('id-ID', dateOptions);

                if (event.end) {
                    if (startDate.toDateString() !== endDate.toDateString()) {
                        dateStr += ' - ' + endDate.toLocaleDateString('id-ID', dateOptions);
                    } else {
                        const timeOptions = {
                            hour: '2-digit',
                            minute: '2-digit'
                        };
                        dateStr += ', ' + startDate.toLocaleTimeString('id-ID', timeOptions) +
                            ' - ' + endDate.toLocaleTimeString('id-ID', timeOptions);
                    }
                }

                // Update modal content
                document.getElementById('eventTitle').textContent = event.title;
                document.getElementById('eventDate').textContent = dateStr;
                document.getElementById('eventLocation').textContent = event.extendedProps.location || 'Lokasi tidak tersedia';
                document.getElementById('eventDescription').textContent = event.extendedProps.description || 'Deskripsi tidak tersedia';

                // Update the "View Event" button link
                document.getElementById('viewEventBtn').href = event.url;

                // Show the modal
                modal.show();
            },
            eventDidMount: function(info) {
                // Apply hover effect
                info.el.addEventListener('mouseenter', function() {
                    info.el.style.transform = 'scale(1.05)';
                });

                info.el.addEventListener('mouseleave', function() {
                    info.el.style.transform = 'scale(1)';
                });
            },
            loading: function(isLoading) {
                if (isLoading) {
                    // Show loading indicator
                    calendarEl.classList.add('loading');
                } else {
                    // Hide loading indicator
                    calendarEl.classList.remove('loading');
                }
            },
            dayMaxEvents: true, // allow "more" link when too many events
            locale: 'id'
        });

        calendar.render();

        // Add event listener to close modal when clicking outside
        eventModalEl.addEventListener('click', function(e) {
            if (e.target === eventModalEl) {
                modal.hide();
            }
        });

        // Add event listener for escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.querySelector('.modal.show')) {
                modal.hide();
            }
        });
    });
</script>
@endsection