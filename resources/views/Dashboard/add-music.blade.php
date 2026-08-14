@extends('Dashboard.master')

@section('Add_Music')
    active
@endsection

@section('body')

<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Add Music
            </span>

            <a class="btn-ghost sm" href="{{ route('Music') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('store_Music') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">Music Title *</label>

                        <input
                            type="text"
                            class="field-input"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Enter Music Title"
                        >

                        @error('title')
                            <small style="color:red; display:block; margin-top:5px;">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>


                    <div class="field">
                        <label class="field-label">Artist *</label>

                        <select class="field-input" name="artist_id">
                            <option value="" disabled {{ old('artist_id') ? '' : 'selected' }}>
                                Select Artist
                            </option>

                            @foreach ($artists as $a)
                                <option
                                    value="{{ $a->artist_id }}"
                                    {{ old('artist_id') == $a->artist_id ? 'selected' : '' }}
                                >
                                    {{ $a->artist_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('artist_id')
                            <small style="color:red; display:block; margin-top:5px;">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                </div>


                <div class="grid-3">

                    <div class="field">
                        <label class="field-label">Album</label>

                        <select class="field-input" name="album_id">
                            <option value="">Select Album</option>

                            @foreach ($albums as $al)
                                <option
                                    value="{{ $al->album_id }}"
                                    {{ old('album_id') == $al->album_id ? 'selected' : '' }}
                                >
                                    {{ $al->album_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('album_id')
                            <small style="color:red; display:block; margin-top:5px;">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>


                    <div class="field">
                        <label class="field-label">Genre *</label>

                        <select class="field-input" name="genre_id">
                            <option value="" disabled {{ old('genre_id') ? '' : 'selected' }}>
                                Select Genre
                            </option>

                            @foreach ($genres as $g)
                                <option
                                    value="{{ $g->genre_id }}"
                                    {{ old('genre_id') == $g->genre_id ? 'selected' : '' }}
                                >
                                    {{ $g->genre_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('genre_id')
                            <small style="color:red; display:block; margin-top:5px;">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>


                    <div class="field">
                        <label class="field-label">Language *</label>

                        <select class="field-input" name="language_id">
                            <option value="" disabled {{ old('language_id') ? '' : 'selected' }}>
                                Select Language
                            </option>

                            @foreach ($languages as $l)
                                <option
                                    value="{{ $l->language_id }}"
                                    {{ old('language_id') == $l->language_id ? 'selected' : '' }}
                                >
                                    {{ $l->language_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('language_id')
                            <small style="color:red; display:block; margin-top:5px;">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                </div>


                <div class="field">
                    <label class="field-label">Release Year *</label>

                    <select class="field-input" name="year_id">
                        <option value="" disabled {{ old('year_id') ? '' : 'selected' }}>
                            Select Year
                        </option>

                        @foreach ($years as $y)
                            <option
                                value="{{ $y->year_id }}"
                                {{ old('year_id') == $y->year_id ? 'selected' : '' }}
                            >
                                {{ $y->year_value }}
                            </option>
                        @endforeach
                    </select>

                    @error('year_id')
                        <small style="color:red; display:block; margin-top:5px;">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                 <div class="field">

                    <label class="field-label">Description</label>

                    <textarea
                        class="field-input"
                        name="description"
                        rows="5"
                        placeholder="Video description"></textarea>

                </div> 

                <div class="field">
                    <label class="field-label">Music File *</label>

                    <label class="upload-area">
                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">
                            <strong>Click to Upload Song</strong><br>
                            MP3, WAV, OGG, M4A
                        </div>

                        <input
                            type="file"
                            name="music_file"
                            accept=".mp3,.wav,.ogg,.m4a"
                            hidden
                        >
                    </label>

                    @error('music_file')
                        <small style="color:red; display:block; margin-top:5px;">
                            {{ $message }}
                        </small>
                    @enderror
                </div>


                <div class="field">
                    <label class="field-label">Thumbnail</label>

                    <label class="upload-area">
                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">
                            <strong>Click to Upload</strong><br>
                            JPG, PNG, WEBP, AVIF
                        </div>

                        <input
                            type="file"
                            name="thumbnail"
                            accept=".jpg,.jpeg,.png,.webp,.avif"
                            hidden
                        >
                    </label>

                    @error('thumbnail')
                        <small style="color:red; display:block; margin-top:5px;">
                            {{ $message }}
                        </small>
                    @enderror
                </div>


                <div class="spacer-16"></div>


                <div style="display:flex;gap:10px;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Music
                    </button>

                    <a href="{{ route('Music') }}" class="btn-ghost">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection