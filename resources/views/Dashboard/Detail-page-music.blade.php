@extends('Dashboard.master')
@section('Music')
    active
@endsection
@section('body')
    <div class="page-body">

        <div class="panel" style="max-width:1440px">

            <div class="panel-header">
                <span class="panel-title">
                    <i class="fa-solid fa-music"></i>
                    Music Detail
                </span>

                <a class="btn-ghost sm" href="{{ route('Music') }}">
                    <i class="fa-solid fa-xmark"></i>
                    Cancel
                </a>
            </div>

            <div style="padding:22px">

                <div class="field">
                    <label class="field-label">Music Title</label>
                    <input type="text" class="field-input" value="{{ $music_detail->title }}" disabled>
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="field-label">Artist</label>
                        <input class="field-input" value="{{ $music_detail->artist->artist_name ?? '-' }}" disabled>
                    </div>
                    <div class="field">
                        <label class="field-label">Album</label>
                        <input class="field-input" value="{{ $music_detail->album->album_name ?? '-' }}" disabled>
                    </div>
                </div>

                <div class="grid-3">
                    <div class="field">
                        <label class="field-label">Genre</label>
                        <input class="field-input" value="{{ $music_detail->genre->genre_name ?? '-' }}" disabled>
                    </div>
                    <div class="field">
                        <label class="field-label">Language</label>
                        <input class="field-input" value="{{ $music_detail->language->language_name ?? '-' }}" disabled>
                    </div>
                    <div class="field">
                        <label class="field-label">Release Year</label>
                        <input class="field-input" value="{{ $music_detail->year->year_value ?? '-' }}" disabled>
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">Total Views</label>
                    <input class="field-input" value="{{ $music_detail->total_views }}" disabled>
                </div>
                 
                 <div class="field">

                    <label class="field-label">Description</label>

                    <textarea
                        class="field-input"
                        name="description"
                        rows="5"
                        placeholder="Video description">{{ $music_detail->description }}</textarea>

                </div> 


                <div class="field">
                    <label class="field-label">Music File</label>

                    @if($music_detail->music_file)

                        <audio controls style="width:100%;">
                            <source src="{{ asset('Dashboard_Assets/music/' . $music_detail->music_file) }}">
                            Your browser does not support the audio element.
                        </audio>

                        <small style="display:block; margin-top:8px;">
                            {{ $music_detail->music_file }}
                        </small>

                    @else
                        <span>No music file uploaded</span>
                    @endif
                </div>
                <div class="field">
                    <label class="field-label">Thumbnail</label>

                    @if($music_detail->thumbnail)
                        <div style="margin-top:10px;">
                            <img src="{{ asset('Dashboard_Assets/music_thumbnails/' . $music_detail->thumbnail) }}"
                                alt="{{ $music_detail->title }}"
                                style="max-width:100%; height:auto; border-radius:12px; display:block;">
                        </div>
                    @else
                        <span>No thumbnail uploaded</span>
                    @endif
                </div>

                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;">
                    <a href="{{ route('Music') }}" class="btn-primary">
                        <i class="fa-solid fa-list"></i>
                        View All
                    </a>

                    <a href="{{ route('Music') }}" class="btn-ghost">
                        Back
                    </a>
                </div>

            </div>

        </div>

    </div>

@endsection