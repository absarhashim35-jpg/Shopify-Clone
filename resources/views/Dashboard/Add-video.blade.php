@extends('Dashboard.master')

@section('Add_Video')
active
@endsection

@section('body')

<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-video"></i>
                Add Video
            </span>

            <a class="btn-ghost sm" href="{{ route('Video') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('store_Video') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">Video Title *</label>
                        <input
                            type="text"
                            class="field-input"
                            name="title"
                            placeholder="Enter Video Title"
                        >
                    </div>

                    <div class="field">
                        <label class="field-label">Artist *</label>

                        <select class="field-input" name="artist_id">
                            <option value="">Select Artist</option>

                            @foreach ($artists as $a)
                                <option value="{{ $a->artist_id }}">
                                    {{ $a->artist_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>


                <div class="grid-3">

                    <div class="field">
                        <label class="field-label">Album</label>

                        <select class="field-input" name="album_id">
                            <option value="">Select Album</option>

                            @foreach ($albums as $al)
                                <option value="{{ $al->album_id }}">
                                    {{ $al->album_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="field">
                        <label class="field-label">Genre</label>

                        <select class="field-input" name="genre_id">

                            @foreach ($genres as $g)
                                <option value="{{ $g->genre_id }}">
                                    {{ $g->genre_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <div class="field">
                        <label class="field-label">Language</label>

                        <select class="field-input" name="language_id">

                            @foreach ($languages as $l)
                                <option value="{{ $l->language_id }}">
                                    {{ $l->language_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>


                <div class="field">

                    <label class="field-label">Release Year</label>

                    <select class="field-input" name="year_id">

                        @foreach ($years as $y)
                            <option value="{{ $y->year_id }}">
                                {{ $y->year_value }}
                            </option>
                        @endforeach

                    </select>

                </div>

                <div class="field">

                    <label class="field-label">Description</label>

                    <textarea
                        class="field-input"
                        name="description"
                        rows="5"
                        placeholder="Video description"
                    ></textarea>

                </div>
                <div class="field">

                    <label class="field-label">Video File *</label>

                    <label class="upload-area">

                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">

                            <strong>Click to Upload Video</strong>

                            <br>

                            MP4, WEBM, MOV, AVI

                        </div>

                        <input
                            type="file"
                            name="video_file"
                            accept=".mp4,.webm,.mov,.avi"
                            hidden
                        >

                    </label>

                </div>




               


                <div class="field">

                    <label class="field-label">Thumbnail</label>

                    <label class="upload-area">

                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">

                            <strong>Click to Upload Thumbnail</strong>

                            <br>

                            JPG, PNG, WEBP, AVIF

                        </div>

                        <input
                            type="file"
                            name="thumnail_video"
                            accept=".jpg,.jpeg,.png,.webp,.avif"
                            hidden
                        >

                    </label>

                </div>


                <div class="spacer-16"></div>


                <div style="display:flex;gap:10px;">

                    <button class="btn-primary" type="submit">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Video

                    </button>


                    <a href="{{ route('Video') }}" class="btn-ghost">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection