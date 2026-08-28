@extends('Dashboard.master')
@section('Slider')
    active
@endsection
@section('body')
    <div class="page-body">
        <div class="panel">
            <div class="panel-header">
                <span class="panel-title">
                    <i class="fa-solid fa-images"></i>
                    Add Slide
                </span>
                <a class="btn-ghost sm" href="{{ route('Slider') }}">
                    <i class="fa-solid fa-xmark"></i>
                    Cancel
                </a>
            </div>

            <div style="padding:22px">
                <form action="{{ route('store_Slide') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="field">
                        <label class="field-label">Badge</label>
                        <input type="text" class="field-input" placeholder="e.g. Latest Release" name="badge">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Title</label>
                        <input type="text" class="field-input" placeholder="Song/Album Title" name="title">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Artist</label>
                        <input type="text" class="field-input" placeholder="Artist Name" name="artist">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Description</label>
                        <textarea class="field-input" rows="3" name="description"></textarea>
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Image</label>
                        <input type="file" class="field-input" name="image" accept="image/*">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Link a Video (Optional)</label>
                        <select class="field-input" name="video_id">
                            <option value="">-- No Video --</option>
                            @foreach ($videos as $video)
                                <option value="{{ $video->video_id }}">{{ $video->title }}</option>
                            @endforeach
                        </select>
                        <small style="color:#888;">Agar select ho to "Watch Video" button ye video chalayega.</small>
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Sort Order</label>
                        <input type="number" class="field-input" name="sort_order" value="0">
                    </div>

                    <div class="spacer-16"></div>

                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <button class="btn-primary" type="submit">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Slide
                        </button>
                        <a class="btn-ghost" href="{{ route('Slider') }}">
                            <i class="fa-solid fa-arrow-left"></i>
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
