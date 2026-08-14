@extends('Dashboard.master')
@section('Add_Language')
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

            <a class="btn-ghost sm" href="genres.php">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('store_Language') }}" method="post">
@csrf
                <div class="field">
                    <label class="field-label">
                     Lanuage Name
                    </label>

                    <input
                        type="text"
                        class="field-input"
                        placeholder="Enter Language Name"
                        name="language_name">
                </div>


                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Genre
                    </button>

                    <a class="btn-ghost" href="genres.php">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
@endsection
