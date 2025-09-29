@extends('layouts.admin')

@section('title', 'Video Details - ' . $video->title)

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Video Details</h1>
        <a href="{{ $video->event ? route('admin.video-contest.event-videos', $video->event->slug) : route('admin.video-contest.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Event Videos
        </a>
    </div>

    <div class="row">
        <!-- Video Preview -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Video Preview</h6>
                </div>
                <div class="card-body">
                    <!-- Video Preview with Fallback -->
                    <div class="video-preview-container mb-3">
                        <!-- Try to load YouTube embed -->
                        <div class="embed-responsive embed-responsive-16by9" id="videoEmbedContainer">
                            <iframe class="embed-responsive-item" id="videoFrame"
                                src="https://www.youtube.com/embed/{{ $video->youtube_id }}?enablejsapi=1"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                onerror="showVideoFallback()">
                            </iframe>
                        </div>

                        <!-- Fallback thumbnail with play button -->
                        <div class="video-fallback" id="videoFallback" style="display: none;">
                            <div class="position-relative">
                                <img src="{{ $video->thumbnail_url }}"
                                    alt="{{ $video->title }}"
                                    class="img-fluid w-100"
                                    style="border-radius: 8px;">
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <a href="{{ $video->youtube_url }}"
                                        target="_blank"
                                        class="btn btn-danger btn-lg rounded-circle">
                                        <i class="bi bi-play-fill"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="mt-2 text-center">
                                <small class="text-muted">YouTube embed tidak tersedia.
                                    <a href="{{ $video->youtube_url }}" target="_blank">Klik untuk menonton di YouTube</a>
                                </small>
                            </div>
                        </div>
                    </div>

                    <h5>{{ $video->title }}</h5>
                    <p class="text-muted">{{ $video->description }}</p>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Duration:</strong> {{ $video->duration }}</p>
                            <p><strong>View Count:</strong> {{ number_format($video->view_count) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Like Count:</strong> {{ number_format($video->like_count) }}</p>
                            <p><strong>YouTube URL:</strong>
                                <a href="{{ $video->youtube_url }}" target="_blank">View on YouTube</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Video Information -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Submission Details</h6>
                </div>
                <div class="card-body">
                    <p><strong>Event:</strong>
                        @if($video->event)
                        {{ $video->event->title }}
                        @else
                        Event tidak ditemukan
                        @endif
                    </p>
                    <p><strong>Submitter:</strong>
                        @if($video->user)
                        {{ $video->user->name }}
                        @else
                        {{ $video->participant_name ?? 'User tidak ditemukan' }}
                        @endif
                    </p>
                    <p><strong>Email:</strong>
                        @if($video->user)
                        {{ $video->user->email }}
                        @else
                        {{ $video->participant_email ?? 'Email tidak tersedia' }}
                        @endif
                    </p>
                    <p><strong>Submitted:</strong> {{ $video->created_at->format('d M Y H:i') }}</p>
                    <p><strong>Status:</strong>
                        @if($video->status === 'pending')
                        <span class="badge badge-warning">Pending</span>
                        @elseif($video->status === 'approved')
                        <span class="badge badge-success">Approved</span>
                        @else
                        <span class="badge badge-danger">Rejected</span>
                        @endif
                    </p>

                    @if($video->approved_by)
                    <p><strong>Approved By:</strong> {{ $video->approvedBy->name }}</p>
                    <p><strong>Approved At:</strong> {{ $video->approved_at->format('d M Y H:i') }}</p>
                    @endif

                    @if($video->admin_notes)
                    <p><strong>Admin Notes:</strong></p>
                    <p class="text-muted">{{ $video->admin_notes }}</p>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            @if($video->status === 'pending')
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.video-contest.approve-video', $video) }}" class="mb-2">
                        @csrf
                        <div class="form-group">
                            <label for="admin_notes">Admin Notes (Optional)</label>
                            <textarea name="admin_notes" id="admin_notes" class="form-control" rows="3"
                                placeholder="Add notes about this approval..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-block"
                            onclick="return confirm('Are you sure you want to approve this video?')">
                            <i class="fas fa-check"></i> Approve Video
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.video-contest.reject-video', $video) }}">
                        @csrf
                        <div class="form-group">
                            <label for="rejection_reason">Rejection Reason</label>
                            <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="3"
                                placeholder="Please provide a reason for rejection..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block"
                            onclick="return confirm('Are you sure you want to reject this video?')">
                            <i class="fas fa-times"></i> Reject Video
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Form Response -->
            @if($video->formResponse)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Response</h6>
                </div>
                <div class="card-body">
                    @php
                    // Check if response_data exists and decode it safely
                    $responses = null;
                    if ($video->formResponse && $video->formResponse->response_data) {
                    if (is_string($video->formResponse->response_data)) {
                    $responses = json_decode($video->formResponse->response_data, true);
                    } else {
                    $responses = $video->formResponse->response_data;
                    }
                    }
                    @endphp

                    @if($responses && is_array($responses))
                    @foreach($responses as $field => $value)
                    <p><strong>{{ ucfirst(str_replace('_', ' ', $field)) }}:</strong> {{ $value }}</p>
                    @endforeach
                    @else
                    <p class="text-muted">No form response data available</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- YouTube Data -->
    @if($youtubeData)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Latest YouTube Data</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <p><strong>Views:</strong> {{ number_format($youtubeData['statistics']['viewCount'] ?? 0) }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Likes:</strong> {{ number_format($youtubeData['statistics']['likeCount'] ?? 0) }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Comments:</strong> {{ number_format($youtubeData['statistics']['commentCount'] ?? 0) }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Published:</strong> {{ isset($youtubeData['snippet']['publishedAt']) ? \Carbon\Carbon::parse($youtubeData['snippet']['publishedAt'])->format('d M Y') : 'N/A' }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.video-contest.sync-video', $video) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-info btn-sm">
                    <i class="fas fa-sync"></i> Sync with YouTube
                </button>
            </form>
        </div>
    </div>
    @endif
</div>

@section('scripts')
<script>
    // Function to show fallback when YouTube embed fails
    function showVideoFallback() {
        document.getElementById('videoEmbedContainer').style.display = 'none';
        document.getElementById('videoFallback').style.display = 'block';
    }

    // Check if iframe loads successfully
    document.addEventListener('DOMContentLoaded', function() {
        const iframe = document.getElementById('videoFrame');
        let fallbackTimer;

        // Set a timeout to show fallback if iframe doesn't load
        fallbackTimer = setTimeout(function() {
            // Check if iframe is still loading or failed
            try {
                // Try to access iframe content to see if it loaded
                iframe.addEventListener('error', showVideoFallback);

                // If no content after 10 seconds, show fallback
                if (!iframe.contentDocument) {
                    showVideoFallback();
                }
            } catch (e) {
                // Cross-origin access denied means it might be loading
                // Check again after a bit more time
                setTimeout(function() {
                    if (iframe.contentWindow.location.href === 'about:blank') {
                        showVideoFallback();
                    }
                }, 5000);
            }
        }, 10000); // 10 second timeout

        // Clear timeout if iframe loads successfully
        iframe.addEventListener('load', function() {
            clearTimeout(fallbackTimer);
        });

        // Handle network errors
        iframe.addEventListener('error', function() {
            clearTimeout(fallbackTimer);
            showVideoFallback();
        });
    });
</script>
@endsection
@endsection