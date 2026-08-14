@extends('Dashboard.master')
@section('User')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-user"></i>
                User Detail
            </span>

            <a class="btn-ghost sm" href="{{ route('User') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <div class="grid-2">
                <div class="field">
                    <label class="field-label">User Name</label>
                    <input type="text" class="field-input" value="{{ $user_detail->fullname }}" disabled>
                </div>
                <div class="field">
                    <label class="field-label">Email</label>
                    <input type="text" class="field-input" value="{{ $user_detail->email }}" disabled>
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label class="field-label">Role</label>
                    <input type="text" class="field-input" value="{{ ucfirst($user_detail->role) }}" disabled>
                </div>
                <div class="field">
                    <label class="field-label">Phone</label>
                    <input type="text" class="field-input" value="{{ $user_detail->phone }}" disabled>
                </div>
            </div>

            <div class="field">
                <label class="field-label">Address</label>
                <textarea class="field-input" rows="3" disabled>{{ $user_detail->address }}</textarea>
            </div>

            <div class="field">
                <label class="field-label">User Image</label><br>
                @if($user_detail->profile_image)
                    <img src="{{ asset('storage/'.$user_detail->profile_image) }}" style="width:100px;height:100px;border-radius:50%;object-fit:cover;" alt="">
                @else
                    <span>No image uploaded</span>
                @endif
            </div>

            <div class="spacer-16"></div>

            <div style="display:flex;gap:10px;">
                <a href="{{ route('Edit_User', $user_detail->user_id) }}" class="btn-primary">
                    <i class="fa-solid fa-pen"></i>
                    Edit User
                </a>

                <a href="{{ route('User') }}" class="btn-ghost">
                    Back
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
