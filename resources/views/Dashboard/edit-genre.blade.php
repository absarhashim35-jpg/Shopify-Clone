@extends('Dashboard.master')
@section('Add_Genre')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Genre
            </span>

            <a class="btn-ghost sm" href="{{ route('Genre') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('Update_Genre', $genre_edit->genre_id) }}" method="post">
@csrf
                <div class="field">
                    <label class="field-label">
                        Genre Name
                    </label>

                    <input
                        type="text"
                        class="field-input"
                        name="genre_name"
                        value="{{ $genre_edit->genre_name }}">
                </div>

                <div class="field">
                    <label class="field-label">
                        Description
                    </label>

                    <textarea
                        class="field-input"
                        rows="5"
                        name="description">{{ $genre_edit->description }}</textarea>
                </div>

                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Genre
                    </button>

                    <a class="btn-ghost" href="{{ route('Genre') }}">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
