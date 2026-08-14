@extends('Dashboard.master')
@section('Album')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Album Detail
            </span>

            <a class="btn-ghost sm" href="{{ route('Album') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <div class="grid-2">
                <div class="field">
                    <label class="field-label">Artist</label>
                    <input class="field-input" value="{{ $album_detail->artist->artist_name ?? '-' }}" disabled>
                </div>
                <div class="field">
                    <label class="field-label">Album Name</label>
                    <input class="field-input" value="{{ $album_detail->album_name }}" disabled>
                </div>
            </div>

            <div class="field">
                <label class="field-label">Release Year</label>
                <input class="field-input" value="{{ $album_detail->release_year }}" disabled>
            </div>

            <div class="field">
                <label class="field-label">Description</label>
                <textarea class="field-input" rows="5" disabled>{{ $album_detail->description }}</textarea>
            </div>

            <div class="field">
                <label class="field-label">Album Image</label><br>
                @if($album_detail->cover_image)
                    <img src="{{ asset('Dashboard_Assets/album_images/'.$album_detail->cover_image) }}" style="width:120px;height:120px;border-radius:10px;object-fit:cover;" alt="">
                @else
                    <span>No image uploaded</span>
                @endif
            </div>

            <div class="spacer-16"></div>

            <div style="display:flex;gap:10px;">
                <a href="{{ route('Album') }}" class="btn-primary">
                    <i class="fa-solid fa-pen"></i>
                    View All
                </a>

                <a href="{{ route('Album') }}" class="btn-ghost">
                    Back
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
