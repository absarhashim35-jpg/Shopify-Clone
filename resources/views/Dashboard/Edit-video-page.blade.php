@extends('Dashboard.master')

@section('Video')
active
@endsection

@section('body')

<div class="page-body">

    <div class="panel" style="max-width:1440px">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Video
            </span>

            @if($video_edit->thumnail_video)
                <img
                    src="{{ asset('Dashboard_Assets/video_thumbnails/'.$video_edit->thumnail_video) }}"
                    style="width:50px;height:50px;border-radius:50%;object-fit:cover;"
                    alt="">
            @endif

        </div>

        <div style="padding:22px">

            <form
                action="{{ route('Update_Video', $video_edit->video_id) }}"
                method="post"
                enctype="multipart/form-data">

                @csrf

                <div class="field">

                    <label class="field-label">Video Title</label>

                    <input
                        type="text"
                        class="field-input"
                        name="title"
                        value="{{ $video_edit->title }}">

                </div>


                <div class="grid-2">

                    <div class="field">

                        <label class="field-label">Artist</label>

                        <select class="field-input" name="artist_id">

                            @foreach ($artists as $a)

                                <option
                                    value="{{ $a->artist_id }}"
                                    @selected($a->artist_id == $video_edit->artist_id)>
                                    {{ $a->artist_name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="field">

                        <label class="field-label">Album</label>

                        <select class="field-input" name="album_id">

                            <option value="">Select Album</option>

                            @foreach ($albums as $al)

                                <option
                                    value="{{ $al->album_id }}"
                                    @selected($al->album_id == $video_edit->album_id)>
                                    {{ $al->album_name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                <div class="grid-3">

                    <div class="field">

                        <label class="field-label">Genre</label>

                        <select class="field-input" name="genre_id">

                            @foreach ($genres as $g)

                                <option
                                    value="{{ $g->genre_id }}"
                                    @selected($g->genre_id == $video_edit->genre_id)>
                                    {{ $g->genre_name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="field">

                        <label class="field-label">Language</label>

                        <select class="field-input" name="language_id">

                            @foreach ($languages as $l)

                                <option
                                    value="{{ $l->language_id }}"
                                    @selected($l->language_id == $video_edit->language_id)>
                                    {{ $l->language_name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="field">

                        <label class="field-label">Release Year</label>

                        <select class="field-input" name="year_id">

                            @foreach ($years as $y)

                                <option
                                    value="{{ $y->year_id }}"
                                    @selected($y->year_id == $video_edit->year_id)>
                                    {{ $y->year_value }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="field">

                    <label class="field-label">Current Video</label>

                    @if($video_edit->video_file)

                        <video
                            controls
                            style="width:100%;border-radius:12px;display:block;">

                            <source
                                src="{{ asset('Dashboard_Assets/video/'.$video_edit->video_file) }}"
                                type="video/mp4">

                            Your browser does not support the video tag.

                        </video>

                    @else

                        <span>No video uploaded</span>

                    @endif

                </div>

 <div class="field">

                    <label class="field-label">
                        Description
                    </label>

                    <textarea
                        class="field-input"
                        name="description"
                        rows="6">{{ $video_edit->description }}</textarea>

                </div>
                <div class="field">

                    <label class="field-label">Upload New Video</label>

                    <label for="video" class="upload-area">

                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">

                            <strong>Click to Upload New Video</strong>

                            <br>

                            MP4, WEBM, MOV, AVI

                        </div>

                    </label>

                    <input
                        type="file"
                        id="video"
                        name="video_file"
                        accept=".mp4,.webm,.mov,.avi"
                        hidden>

                </div>


               


                <div class="field">

                    <label class="field-label">
                        Video Thumbnail
                    </label>

                    <label for="thumb" class="upload-area">

                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">

                            <strong>Click to Upload New Thumbnail</strong>

                            <br>

                            JPG, PNG, WEBP, AVIF

                        </div>

                    </label>

                    <input
                        type="file"
                        id="thumb"
                        name="thumnail_video"
                        accept=".jpg,.jpeg,.png,.webp,.avif"
                        hidden>

                </div>


                <div class="spacer-16"></div>


                <div style="display:flex;gap:10px;">

                    <button
                        class="btn-primary"
                        type="submit">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Update Video

                    </button>


                    <a
                        class="btn-ghost"
                        href="{{ route('Video') }}">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection