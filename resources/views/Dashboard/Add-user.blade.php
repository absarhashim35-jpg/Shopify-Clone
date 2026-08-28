@extends('Dashboard.master')
@section('Add_User')
active
@endsection
@section('body')

<div class="page-body">

    <div class="panel" style="max-width:1200px">

        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Add User
            </span>

            <a class="btn-ghost sm" href="{{ route('User') }}">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
        </div>

        <div style="padding:22px">

            <form action="{{ route('store_User') }}" method="post" enctype="multipart/form-data">
@csrf
                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">User Name</label>
                        <input type="text" class="field-input" name="fullname" placeholder="Enter Name">
                    </div>
                    <div class="field">
                        <label class="field-label">Email</label>
                        <input type="email" class="field-input" name="email" placeholder="Enter Email">
                    </div>



                </div>

                <div class="grid-2">

                    <div class="field">
                        <label class="field-label">Role</label>
                        <select class="field-input" name="role">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>

                        </select>
                    </div>

                    <div class="field">
                        <label class="field-label">Phone</label>
                        <input type="tel" class="field-input" name="phone" placeholder="Enter Phone">
                    </div>

                </div>


                    <div class="field">
                        <label class="field-label">Gender</label>
                        <select class="field-input" name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>


                <div class="field">
                    <label class="field-label">Address</label>
                    <textarea class="field-input" name="address" rows="3   " placeholder="Address"></textarea>
                </div>
                <div class="field">
                    <label class="field-label">Password</label>
                    <input type="password" class="field-input" name="password" placeholder="Password">
                </div>


                <div class="field">
                    <label class="field-label">User Image</label>

                    <label class="upload-area">
                        <i class="fa-solid fa-cloud-arrow-up up-icon"></i>

                        <div class="up-text">
                            <strong>Click to Upload</strong><br>
                            JPG, PNG, WEBP
                        </div>
                        <input type="file" name="profile_image" hidden>
                    </label>

                </div>



                <div class="spacer-16"></div>

                <div style="display:flex;gap:10px;">

                    <button class="btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save User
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