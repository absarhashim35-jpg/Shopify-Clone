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
                    Edit Slide
                </span>
                <a class="btn-ghost sm" href="{{ route('Slider') }}">
                    <i class="fa-solid fa-xmark"></i>
                    Cancel
                </a>
            </div>

            <div style="padding:22px">
                <form action="{{ route('Update_Slide', $slide_edit->slide_id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="field">
                        <label class="field-label">Badge</label>
                        <input type="text" class="field-input" name="badge" value="{{ $slide_edit->badge }}">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Title</label>
                        <input type="text" class="field-input" name="title" value="{{ $slide_edit->title }}">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Artist</label>
                        <input type="text" class="field-input" name="artist" value="{{ $slide_edit->artist }}">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Description</label>
                        <textarea class="field-input" rows="3" name="description">{{ $slide_edit->description }}</textarea>
                    </div>
                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Link a Video (Optional)</label>
                        <select class="field-input" name="video_id">
                            <option value="">-- No Video --</option>
                            @foreach ($videos as $video)
                                <option value="{{ $video->video_id }}" @selected($slide_edit->video_id == $video->video_id)>
                                    {{ $video->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Current Image</label>
                        <img src="{{ asset('Dashboard_Assets/slider_images/' . $slide_edit->image) }}"
                            style="width:150px;border-radius:6px;display:block;margin-bottom:10px;">
                        <input type="file" class="field-input" name="image" accept="image/*">
                    </div>

                    <div class="spacer-16"></div>

                    <div class="field">
                        <label class="field-label">Sort Order</label>
                        <input type="number" class="field-input" name="sort_order" value="{{ $slide_edit->sort_order }}">
                    </div>

                    <div class="spacer-16"></div>

                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <button class="btn-primary" type="submit">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Update Slide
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
