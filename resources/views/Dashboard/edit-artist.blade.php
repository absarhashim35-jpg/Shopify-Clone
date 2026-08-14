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
                Edit Artist
            </span>

            <a class="btn-ghost sm" href="{{ route('Artist') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('Update_Artist', $artist_edit->artist_id) }}" method="post" enctype="multipart/form-data">
@csrf
                <div class="grid-1 py-3">

                    <div class="field">
                        <label class="field-label">Artist Name *</label>
                        <input type="text" class="field-input" name="artist_name" value="{{ $artist_edit->artist_name }}">
                    </div>

                </div>


                <div class="field">
                    <label class="field-label">Description</label>
                    <textarea class="field-input" name="biography" rows="5">{{ $artist_edit->biography }}</textarea>
                </div>

                <div class="field">
                    <label class="field-label">Artist Image</label>

                    @if($artist_edit->artist_image)
                        <img src="{{ asset('Dashboard_Assets/artist_images/'.$artist_edit->artist_image) }}" style="width:70px;height:70px;border-radius:50%;object-fit:cover;margin-bottom:10px;" alt="">
                    @endif

                    <label class="upload-area">
                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">
                            <strong>Click to Upload New Image</strong><br>
                            JPG, PNG, WEBP
                        </div>
                        <input type="file" name="artist_image" hidden>
                    </label>

                </div>



                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Artist
                    </button>

                    <a href="{{ route('Artist') }}" class="btn-ghost">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
