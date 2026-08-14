@extends('Dashboard.master')

@section('Music')
active
@endsection

@section('body')

<div class="page-body">

    <div class="panel" style="max-width:1440px">

        <div class="panel-header">
    <span class="panel-title">
        <i class="fa-solid fa-pen-to-square"></i>
        Edit Music
    </span>

    @if($music_edit->thumbnail)
        <img
            src="{{ asset('Dashboard_Assets/music_thumbnails/' . $music_edit->thumbnail) }}"
            style="width:50px;height:50px;border-radius:50%;object-fit:cover;"
            alt="{{ $music_edit->title }}"
        >
    @endif
</div>

        <div style="padding:22px">

            <form action="{{ route('Update_Music', $music_edit->music_id) }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="field">
                    <label class="field-label">Music Title *</label>

                    <input
                        type="text"
                        class="field-input"
                        name="title"
                        value="{{ old('title', $music_edit->title) }}"
                    >

                    @error('title')
                        <small style="color:red;">{{ $message }}</small>
                    @enderror
                </div>


                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">Artist *</label>

                        <select class="field-input" name="artist_id">

                            @foreach ($artists as $a)
                                <option
                                    value="{{ $a->artist_id }}"
                                    @selected(old('artist_id', $music_edit->artist_id) == $a->artist_id)
                                >
                                    {{ $a->artist_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('artist_id')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">

                        <label class="field-label">
                            Album
                        </label>

                        <select class="field-input" name="album_id">

                            <option value="">Select Album</option>

                            @foreach ($albums as $al)
                                <option
                                    value="{{ $al->album_id }}"
                                    @selected(old('album_id', $music_edit->album_id) == $al->album_id)
                                >
                                    {{ $al->album_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('album_id')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>

                </div>


                <div class="grid-3">

                    <div class="field">

                        <label class="field-label">
                            Genre
                        </label>

                        <select class="field-input" name="genre_id">

                            @foreach ($genres as $g)
                                <option
                                    value="{{ $g->genre_id }}"
                                    @selected(old('genre_id', $music_edit->genre_id) == $g->genre_id)
                                >
                                    {{ $g->genre_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('genre_id')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">

                        <label class="field-label">
                            Language
                        </label>

                        <select class="field-input" name="language_id">

                            @foreach ($languages as $l)
                                <option
                                    value="{{ $l->language_id }}"
                                    @selected(old('language_id', $music_edit->language_id) == $l->language_id)
                                >
                                    {{ $l->language_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('language_id')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="field">

                        <label class="field-label">
                            Release Year
                        </label>

                        <select class="field-input" name="year_id">

                            @foreach ($years as $y)
                                <option
                                    value="{{ $y->year_id }}"
                                    @selected(old('year_id', $music_edit->year_id) == $y->year_id)
                                >
                                    {{ $y->year_value }}
                                </option>
                            @endforeach

                        </select>

                        @error('year_id')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                    <div class="field">

                        <label class="field-label">
                            Total Views
                        </label>

                        <input
                            type="number"
                            class="field-input"
                            name="total_views"
                            value="{{ old('total_views', $music_edit->total_views) }}"
                        >

                        @error('total_views')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>

                      <div class="field">

                    <label class="field-label">Description</label>

                    <textarea
                        class="field-input"
                        name="description"
                        rows="5"
                        placeholder="Video description">{{ $music_edit->description }}</textarea>

                </div> 


                <div class="field">

                    <label class="field-label">
                        Current Music
                    </label>

                    @if($music_edit->music_file)

                        <audio controls style="width:100%;">
                            <source src="{{ asset('Dashboard_Assets/music/' . $music_edit->music_file) }}">
                            Your browser does not support the audio element.
                        </audio>

                    @else

                        <span>No music file uploaded</span>

                    @endif

                </div>


                <div class="field">

                    <label class="field-label">
                        Upload New Music
                    </label>

                    <label for="music_file" class="upload-area">

                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">

                            <strong>Click to Upload New Song</strong>

                            <br>

                            MP3, WAV, OGG, M4A

                        </div>

                    </label>

                    <input
                        type="file"
                        id="music_file"
                        name="music_file"
                        accept=".mp3,.wav,.ogg,.m4a"
                        hidden
                    >

                    @error('music_file')
                        <small style="color:red;">{{ $message }}</small>
                    @enderror

                </div>

                <div class="field">

                    <label class="field-label">
                        Upload New Thumbnail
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
                        name="thumbnail"
                        accept=".jpg,.jpeg,.png,.webp,.avif"
                        hidden
                    >

                    @error('thumbnail')
                        <small style="color:red;">{{ $message }}</small>
                    @enderror

                </div>


                <div class="spacer-16"></div>


                <div style="display:flex;gap:10px;">

                    <button
                        class="btn-primary"
                        type="submit"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Update Music

                    </button>


                    <a
                        class="btn-ghost"
                        href="{{ route('Music') }}"
                    >

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection