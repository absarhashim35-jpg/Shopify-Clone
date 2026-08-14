@extends('Dashboard.master')
@section('Add_Year')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Add Year
            </span>

            <a class="btn-ghost sm" href="{{ route('Year') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('store_Year') }}" method="post">
@csrf
                <div class="grid-1 ">
                    <div class="field">
                        <label class="field-label">Year</label>
                        <input class="field-input" type="number" name="year_value" placeholder="e.g. 2025">
                    </div>

                </div>




                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Year
                    </button>

                    <a href="{{ route('Year') }}" class="btn-ghost">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
