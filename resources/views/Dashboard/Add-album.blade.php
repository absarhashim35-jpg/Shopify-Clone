@extends('Dashboard.master')
@section('Add_Album')
active
@endsection
@section('body')

<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Add Album
            </span>

            <a class="btn-ghost sm" href="{{ route('Album') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('store_Album') }}" method="post" enctype="multipart/form-data">
@csrf
                <div class="grid-2 ">

                    <div class="field">
                        <label class="field-label">Artist *</label>
                        <select class="field-input" name="artist_id">
                            <option selected disabled value="">Select Artist</option>
                            @foreach ($artists as $a)
                                <option value="{{ $a->artist_id }}">{{ $a->artist_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label">Album Name</label>
                        <input class="field-input" name="album_name" placeholder="Album Name">
                    </div>
                </div>

                <div class="field">
                    <label class="field-label">Release Year</label>
                    <input class="field-input" type="number" name="release_year" placeholder="e.g. 2025">
                </div>
                <div class="field">
                    <label class="field-label">Description</label>
                    <textarea class="field-input" name="description" rows="5" placeholder="Album description"></textarea>
                </div>

                <div class="field">
                    <label class="field-label">Album Image</label>

                    <label class="upload-area">
                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">
                            <strong>Click to Upload</strong><br>
                            JPG, PNG, WEBP
                        </div>
                        <input type="file" name="cover_image" hidden>
                    </label>

                </div>



                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Album
                    </button>

                    <a href="{{ route('Album') }}" class="btn-ghost">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
