@extends('Dashboard.master')

@section('Video')
    active
@endsection

@section('body')

    <div class="page-body">

        <div class="panel" style="max-width:1440px">

            <div class="panel-header">
                <span class="panel-title">
                    <i class="fa-solid fa-video"></i>
                    Video Detail
                </span>

                @if($video_detail->thumnail_video)
                    <img src="{{ asset('Dashboard_Assets/video_thumbnails/' . $video_detail->thumnail_video) }}"
                        style="width:50px;height:50px;border-radius:50%;object-fit:cover;" alt="Video Thumbnail">
                @endif
            </div>

            <div style="padding:22px">

                <div class="field">
                    <label class="field-label">Video Title</label>
                    <input type="text" class="field-input" value="{{ $video_detail->title }}" disabled>
                </div>

                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">Artist</label>
                        <input class="field-input" value="{{ $video_detail->artist->artist_name ?? '-' }}" disabled>
                    </div>

                    <div class="field">
                        <label class="field-label">Album</label>
                        <input class="field-input" value="{{ $video_detail->album->album_name ?? '-' }}" disabled>
                    </div>

                </div>

                <div class="grid-3">

                    <div class="field">
                        <label class="field-label">Genre</label>
                        <input class="field-input" value="{{ $video_detail->genre->genre_name ?? '-' }}" disabled>
                    </div>

                    <div class="field">
                        <label class="field-label">Language</label>
                        <input class="field-input" value="{{ $video_detail->language->language_name ?? '-' }}" disabled>
                    </div>

                    <div class="field">
                        <label class="field-label">Release Year</label>
                        <input class="field-input" value="{{ $video_detail->year->year_value ?? '-' }}" disabled>
                    </div>

                </div>

                <div class="field">
                    <label class="field-label">Total Views</label>

                    <input class="field-input" value="{{ $video_detail->total_view }}" disabled>
                </div>
                <div class="field">

                    <label class="field-label">Description</label>

                    <textarea class="field-input" rows="5" disabled>{{ $video_detail->description }}</textarea>

                </div>
                <div class="field">

                    <label class="field-label">Video</label>

                    @if($video_detail->video_file)

                        <video controls width="100%" style="border-radius:12px;display:block;">
                            <source src="{{ asset('Dashboard_Assets/video/' . $video_detail->video_file) }}" type="video/mp4">

                            Your browser does not support the video tag.
                        </video>

                    @else

                        <span>No video uploaded</span>

                    @endif

                </div>

                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;">

                    <a href="{{ route('Video') }}" class="btn-primary">
                        <i class="fa-solid fa-list-ul"></i>
                        View All
                    </a>

                    <a href="{{ route('Video') }}" class="btn-ghost">
                        Back
                    </a>

                </div>

            </div>

        </div>

    </div>

@endsection