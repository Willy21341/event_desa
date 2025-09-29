<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'maps_embed',
        'image',
        'regulation_image',
        'start_date',
        'end_date',
        'max_participants',
        'current_participants',
        'contact_email',
        'contact_phone',
        'category',
        'is_active',
        'website',
        'facebook',
        'instagram',
        'twitter',
        'tiktok',
        'contact_email_required',
        'is_video_contest',
        'max_videos_per_participant',
        'video_upload_start',
        'video_upload_end',
        'voting_start',
        'voting_end',
        'video_contest_rules',
        'video_categories'
    ];

    // Convert dates to Carbon instances
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'is_video_contest' => 'boolean',
        'video_upload_start' => 'datetime',
        'video_upload_end' => 'datetime',
        'voting_start' => 'datetime',
        'voting_end' => 'datetime',
        'video_categories' => 'array'
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the tickets for the event
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Get the form templates for the event
     */
    public function formTemplates(): HasMany
    {
        return $this->hasMany(FormTemplate::class);
    }

    /**
     * Get the registration form template for this event, if it exists
     */
    public function registrationForm()
    {
        return $this->formTemplates()->where('type', 'registration')->where('is_active', true)->first();
    }

    /**
     * Check if this event has a valid registration form
     */
    public function hasRegistrationForm(): bool
    {
        return $this->registrationForm() !== null;
    }

    /**
     * Get the form responses for the event
     */
    public function formResponses(): HasMany
    {
        return $this->hasMany(FormResponse::class);
    }

    /**
     * Get the stands for the event
     */
    public function stands(): HasMany
    {
        return $this->hasMany(Stand::class);
    }

    // Relasi multiple images dinonaktifkan untuk simplifikasi sistem
    // Kembali menggunakan kolom image dan regulation_image pada tabel events

    /**
     * Get the stand bookings for the event
     */
    public function standBookings(): HasMany
    {
        return $this->hasMany(StandBooking::class);
    }

    /**
     * Get the registrations for the event
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Check if event registration is open
     */
    public function isRegistrationOpen(): bool
    {
        // If max participants is reached
        if ($this->max_participants > 0 && $this->current_participants >= $this->max_participants) {
            return false;
        }

        // If event has already ended
        if ($this->end_date && $this->end_date->isPast()) {
            return false;
        }

        return $this->is_active;
    }

    /**
     * Get the youtube videos for the event
     */
    public function youtubeVideos(): HasMany
    {
        return $this->hasMany(YoutubeVideo::class);
    }

    /**
     * Get approved youtube videos for the event
     */
    public function approvedYoutubeVideos(): HasMany
    {
        return $this->hasMany(YoutubeVideo::class)->where('status', 'approved');
    }

    /**
     * Check if this event is a video contest
     */
    public function isVideoContest(): bool
    {
        return $this->is_video_contest;
    }

    /**
     * Get video contest categories
     */
    public function getVideoCategories(): array
    {
        return $this->video_categories ? json_decode($this->video_categories, true) : [];
    }

    /**
     * Check if video upload period is active
     */
    public function isVideoUploadPeriodActive(): bool
    {
        if (!$this->isVideoContest()) {
            return false;
        }

        $now = now();

        if ($this->video_upload_start && $this->video_upload_end) {
            return $now->between($this->video_upload_start, $this->video_upload_end);
        }

        // If no specific upload period, use event period
        return $now->between($this->start_date, $this->end_date);
    }

    /**
     * Check if voting period is active
     * Updated: Voting is active immediately after video approval until event ends
     */
    public function isVotingPeriodActive(): bool
    {
        if (!$this->isVideoContest()) {
            return false;
        }

        $now = now();

        // Voting is active from event start until event end
        // No separate voting period - simplified flow
        return $this->is_active &&
            $now->greaterThanOrEqualTo($this->start_date) &&
            $now->lessThanOrEqualTo($this->end_date);
    }

    /**
     * Get video contest leaderboard
     */
    public function getVideoLeaderboard($limit = 10)
    {
        return $this->approvedYoutubeVideos()
            ->orderBy('like_count', 'desc')
            ->orderBy('view_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get total video submissions for this event
     */
    public function getTotalVideoSubmissions(): int
    {
        return $this->youtubeVideos()->count();
    }

    /**
     * Get approved video submissions for this event
     */
    public function getApprovedVideoSubmissions(): int
    {
        return $this->approvedYoutubeVideos()->count();
    }

    /**
     * Accessor for submission_start_date (maps to video_upload_start)
     */
    public function getSubmissionStartDateAttribute()
    {
        return $this->video_upload_start;
    }

    /**
     * Accessor for submission_end_date (maps to video_upload_end)
     */
    public function getSubmissionEndDateAttribute()
    {
        return $this->video_upload_end;
    }

    /**
     * Accessor for voting_start_date (maps to voting_start)
     */
    public function getVotingStartDateAttribute()
    {
        return $this->voting_start;
    }

    /**
     * Accessor for voting_end_date (maps to voting_end)
     */
    public function getVotingEndDateAttribute()
    {
        return $this->voting_end;
    }

    /**
     * Accessor for voting_open attribute
     */
    public function getVotingOpenAttribute(): bool
    {
        return $this->isVotingPeriodActive();
    }

    /**
     * Get event status based on dates
     */
    public function getStatusAttribute(): string
    {
        $now = now();

        // If event is not active, it's inactive
        if (!$this->is_active) {
            return 'inactive';
        }

        // Check if event has started
        if ($this->start_date && $now->isBefore($this->start_date)) {
            return 'upcoming';
        }

        // Check if event has ended
        if ($this->end_date && $now->isAfter($this->end_date)) {
            return 'finished';
        }

        // Event is currently active
        return 'active';
    }

    /**
     * Get youtube videos for the event (alias for youtubeVideos)
     */
    public function videos(): HasMany
    {
        return $this->youtubeVideos();
    }
}
