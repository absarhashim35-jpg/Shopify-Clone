@extends('Dashboard.master')
@section('Artist')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Artist Detail
            </span>

            <a class="btn-ghost sm" href="{{ route('Artist') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <div class="grid-1 py-3">

                <div class="field">
                    <label class="field-label">Artist Name</label>
                    <input type="text" class="field-input" value="{{ $artist_detail->artist_name }}" disabled>
                </div>

            </div>

            <div class="field">
                <label class="field-label">Description</label>
                <textarea class="field-input" rows="5" disabled>{{ $artist_detail->biography }}</textarea>
            </div>
            <div class="field">
                <label class="field-label">Artist Image</label><br>
                @if($artist_detail->artist_image)
                    <img src="{{ asset('Dashboard_Assets/artist_images/'.$artist_detail->artist_image) }}" style="width:120px;height:120px;border-radius:10px;object-fit:cover;" alt="">
                @else
                    <span>No image uploaded</span>
                @endif
            </div>

            <div class="spacer-16"></div>

            <div style="display:flex;gap:10px;">
                <a href="{{ route('Artist') }}" class="btn-primary">
                    View All
                </a>

                <a href="{{ route('Artist') }}" class="btn-ghost">
                    Back
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
