@extends('Dashboard.master')
@section('User')
active
@endsection
@section('body')

<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Edit User
            </span>

            <a class="btn-ghost sm" href="{{ route('User') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('Update_User', $user_edit->user_id) }}" method="post" enctype="multipart/form-data">
@csrf
                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">User Name</label>
                        <input type="text" class="field-input" name="fullname" value="{{ $user_edit->fullname }}">
                    </div>
                    <div class="field">
                        <label class="field-label">Email</label>
                        <input type="email" class="field-input" name="email" value="{{ $user_edit->email }}">
                    </div>



                </div>

                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">Role</label>
                        <select class="field-input" name="role">
                            <option value="user" @selected($user_edit->role == 'user')>User</option>
                            <option value="admin" @selected($user_edit->role == 'admin')>Admin</option>

                        </select>
                    </div>

                    <div class="field">
                        <label class="field-label">Phone</label>
                        <input type="tel" class="field-input" name="phone" value="{{ $user_edit->phone }}">
                    </div>

                </div>

                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">Gender</label>
                        <select class="field-input" name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male" @selected($user_edit->gender == 'Male')>Male</option>
                            <option value="Female" @selected($user_edit->gender == 'Female')>Female</option>
                            <option value="Other" @selected($user_edit->gender == 'Other')>Other</option>
                        </select>
                    </div>

                </div>

                <div class="field">
                    <label class="field-label">Address</label>
                    <textarea class="field-input" name="address" rows="3   ">{{ $user_edit->address }}</textarea>
                </div>
                <div class="field">
                    <label class="field-label">Password</label>
                    <input type="password" class="field-input" name="password" placeholder="Leave blank to keep current password">
                </div>


                <div class="field">
                    <label class="field-label">User Image</label>

                    @if($user_edit->profile_image)
                        <img src="{{ asset($user_edit->profile_image) }}" style="width:70px;height:70px;border-radius:50%;object-fit:cover;margin-bottom:10px;" alt="">
                    @endif

                    <label class="upload-area">
                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">
                            <strong>Click to Upload New Image</strong><br>
                            JPG, PNG, WEBP
                        </div>
                        <input type="file" name="profile_image" hidden>
                    </label>

                </div>



                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update User
                    </button>

                    <a href="{{ route('User') }}" class="btn-ghost">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection