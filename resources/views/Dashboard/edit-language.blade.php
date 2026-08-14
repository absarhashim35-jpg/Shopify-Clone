@extends('Dashboard.master')
@section('Add_Genre')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-layer-group"></i>
                Add Lanuage
            </span>

            <a class="btn-ghost sm" href="{{ route('Language') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{route('Update_Language',$language_edit->language_id)}}" method="post">
@csrf
                <div class="field">
                    <label class="field-label">
                     Language Name
                    </label>

                    <input
                        type="text"
                        class="field-input"
                        placeholder="Enter Genre Name"
                        name="lang_name"
                        value="{{$language_edit->language_name}}">
                </div>


                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Language
                    </button>

                    <a class="btn-ghost" href="{{ route('Language') }}">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
