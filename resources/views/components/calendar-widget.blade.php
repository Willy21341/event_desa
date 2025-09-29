<div class="calendar-widget card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Upcoming Events</h5>
    </div>
    <div class="card-body">
        <div id="mini-calendar"></div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
<style>
    .calendar-widget .fc-toolbar-title {
        font-size: 1.25em;
    }

    .calendar-widget .fc-button {
        padding: 0.2em 0.65em;
        font-size: 0.9em;
    }

    .calendar-widget .fc-view-harness {
        min-height: 300px;
    }

    .calendar-widget .fc-header-toolbar {
        margin-bottom: 0.75em !important;
    }

    .calendar-widget .fc-daygrid-day-number {
        font-size: 0.9em;
    }

    .calendar-widget .fc-daygrid-event {
        padding: 1px 3px;
        font-size: 0.85em;
    }

    .calendar-widget .fc-toolbar.fc-header-toolbar {
        flex-direction: column;
        gap: 0.5rem;
    }

    .calendar-widget .fc-toolbar-chunk:nth-child(1) {
        order: 2;
    }

    .calendar-widget .fc-toolbar-chunk:nth-child(2) {
        order: 1;
    }

    .calendar-widget .fc-toolbar-chunk:nth-child(3) {
        order: 3;
    }

    @media (min-width: 768px) {
        .calendar-widget .fc-toolbar.fc-header-toolbar {
            flex-direction: row;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize FullCalendar mini calendar
        const calendarEl = document.getElementById('mini-calendar');

        if (calendarEl) {
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next',
                    center: 'title',
                    right: 'today'
                },
                themeSystem: 'bootstrap5',
                events: "{{ route('calendar.events') }}",
                height: 'auto',
                contentHeight: 'auto',
                dayMaxEvents: 1, // Show only 1 event per day
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                eventDisplay: 'block',
                eventClick: function(info) {
                    window.location.href = info.event.url;
                }
            });

            calendar.render();
        }
    });
</script>
@endpush