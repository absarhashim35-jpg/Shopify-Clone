@extends('Website._master')

@section('body')
    <main class="kk-profile-page">

        <div class="kk-profile-container">

            <div class="kk-profile-header">

                <div class="kk-profile-avatar-wrapper">

                    @if (Auth::user()->profile_image)
                        <img src="{{ asset(Auth::user()->profile_image) }}" alt="Profile Image"
                            class="kk-profile-avatar-image">
                    @else
                        <div class="kk-profile-avatar">
                            {{ strtoupper(substr(Auth::user()->fullname, 0, 1)) }}
                        </div>
                    @endif

                    <form action="{{ route('profile.image.update') }}" method="POST" enctype="multipart/form-data"
                        id="profileImageForm">
                        @csrf

                        <input type="file" name="profile_image" id="profileImageInput"
                            accept="image/jpeg,image/png,image/jpg,image/webp" hidden>

                        <button type="button" class="kk-avatar-edit" title="Change profile image"
                            onclick="document.getElementById('profileImageInput').click()">
                            <i class="fa-solid fa-pencil"></i>
                        </button>
                    </form>

                </div>
                <div class="kk-profile-info">

                    <span class="kk-profile-label">
                        Profile
                    </span>

                    <h1>
                        {{ Auth::user()->fullname }}
                    </h1>

                    <p>
                        {{ Auth::user()->email }}
                    </p>

                </div>

            </div>

<div class="kk-profile-card">

    <div class="kk-profile-card-header">

        <div>
            <h2>Your Profile</h2>
            <p>Manage your personal information</p>
        </div>

        <button
            type="button"
            class="kk-edit-btn"
            id="editProfileBtn"
        >
            <i class="fa-solid fa-pen"></i>
            Edit Profile
        </button>

    </div>


    <div
        class="kk-profile-details"
        id="profileView"
    >

        <div class="kk-profile-field">

            <span class="kk-field-label">
                Full Name
            </span>

            <div class="kk-field-value">
                {{ Auth::user()->fullname }}
            </div>

        </div>


        <div class="kk-profile-field">

            <span class="kk-field-label">
                Email Address
            </span>

            <div class="kk-field-value">
                {{ Auth::user()->email }}
            </div>

        </div>


        <div class="kk-profile-field">

            <span class="kk-field-label">
                Date of Birth
            </span>

            <div class="kk-field-value">
                {{ Auth::user()->date_of_birth ?? 'Not added' }}
            </div>

        </div>


        <div class="kk-profile-field">

            <span class="kk-field-label">
                Gender
            </span>

            <div class="kk-field-value">
                {{ Auth::user()->gender ?? 'Not added' }}
            </div>

        </div>


        <div class="kk-profile-field">

            <span class="kk-field-label">
                Account Type
            </span>

            <div class="kk-field-value">
                {{ ucfirst(Auth::user()->role ?? 'user') }}
            </div>

        </div>

    </div>


    <form
        action="{{ route('profile.update') }}"
        method="POST"
        id="profileEditForm"
        style="display: none;"
    >

        @csrf

        <div class="kk-profile-details">

            <div class="kk-profile-field">

                <label class="kk-field-label">
                    Full Name
                </label>

                <input
                    type="text"
                    name="fullname"
                    value="{{ Auth::user()->fullname }}"
                    class="kk-profile-input"
                    required
                >

            </div>


            <div class="kk-profile-field">

                <label class="kk-field-label">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ Auth::user()->email }}"
                    class="kk-profile-input"
                    required
                >

            </div>


            <div class="kk-profile-field">

                <label class="kk-field-label">
                    Date of Birth
                </label>

                <input
                    type="date"
                    name="date_of_birth"
                    value="{{ Auth::user()->date_of_birth }}"
                    class="kk-profile-input"
                >

            </div>


            <div class="kk-profile-field">

                <label class="kk-field-label">
                    Gender
                </label>

                <select
                    name="gender"
                    class="kk-profile-input"
                >
                    <option value="">Select Gender</option>

                    <option
                        value="Male"
                        {{ Auth::user()->gender == 'Male' ? 'selected' : '' }}
                    >
                        Male
                    </option>

                    <option
                        value="Female"
                        {{ Auth::user()->gender == 'Female' ? 'selected' : '' }}
                    >
                        Female
                    </option>

                    <option
                        value="Other"
                        {{ Auth::user()->gender == 'Other' ? 'selected' : '' }}
                    >
                        Other
                    </option>
                </select>

            </div>


            <div class="kk-profile-field">

                <span class="kk-field-label">
                    Account Type
                </span>

                <div class="kk-field-value">
                    {{ ucfirst(Auth::user()->role ?? 'user') }}
                </div>

            </div>

        </div>


        <div class="kk-profile-actions">

            <button
                type="button"
                class="kk-cancel-btn"
                id="cancelProfileBtn"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="kk-save-btn"
            >
                <i class="fa-solid fa-check"></i>
                Save Changes
            </button>

        </div>

    </form>

</div>


            <div class="kk-profile-card kk-account-card">

                <div class="kk-profile-card">

                    <div class="kk-profile-card-header">

                        <div>
                            <h2>Additional Information</h2>
                            <p>Your contact information</p>
                        </div>

                        <button
                            type="button"
                            class="kk-edit-btn"
                            id="editAdditionalBtn"
                        >
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                    </div>


                    <div
                        class="kk-profile-details"
                        id="additionalView"
                    >

                        <div class="kk-profile-field">

                            <span class="kk-field-label">
                                Phone Number
                            </span>

                            <div class="kk-field-value">
                                {{ Auth::user()->phone }}
                            </div>

                        </div>


                        <div class="kk-profile-field">

                            <span class="kk-field-label">
                                Address
                            </span>

                            <div class="kk-field-value">
                                {{ Auth::user()->address }}
                            </div>

                        </div>

                    </div>


                    <form
                        action="{{ route('profile.additional.update') }}"
                        method="POST"
                        id="additionalEditForm"
                        style="display: none;"
                    >

                        @csrf

                        <div class="kk-profile-details">

                            <div class="kk-profile-field">

                                <label for="phone" class="kk-field-label">
                                    Phone Number
                                </label>

                                <input type="text" id="phone" name="phone" class="kk-profile-input"
                                    value="{{ old('phone', Auth::user()->phone) }}" required>

                            </div>


                            <div class="kk-profile-field">

                                <label for="address" class="kk-field-label">
                                    Address
                                </label>

                                <input type="text" id="address" name="address" class="kk-profile-input"
                                    value="{{ old('address', Auth::user()->address) }}" required>

                            </div>

                        </div>


                        <div class="kk-profile-actions">

                            <button
                                type="button"
                                class="kk-cancel-btn"
                                id="cancelAdditionalBtn"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="kk-save-btn"
                            >
                                <i class="fa-solid fa-check"></i>
                                Save Changes
                            </button>

                        </div>

                    </form>

                </div>

                <div class="kk-account-actions">

                    <a href="#" class="kk-profile-action">

                        <span class="kk-action-icon">
                            <i class="fa-solid fa-lock"></i>
                        </span>

                        <span>
                            <strong>Change Password</strong>
                            <small>Update your account password</small>
                        </span>

                        <i class="fa-solid fa-chevron-right"></i>

                    </a>


                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit" class="kk-profile-action kk-logout-action">

                            <span class="kk-action-icon">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </span>

                            <span>
                                <strong>Log Out</strong>
                                <small>Sign out from your account</small>
                            </span>

                            <i class="fa-solid fa-chevron-right"></i>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </main>
    <script>
          document.addEventListener('DOMContentLoaded', function () {

        const editBtn = document.getElementById('editProfileBtn');
        const cancelBtn = document.getElementById('cancelProfileBtn');

        const profileView = document.getElementById('profileView');
        const profileEditForm = document.getElementById('profileEditForm');

        editBtn.addEventListener('click', function () {

            profileView.style.display = 'none';
            profileEditForm.style.display = 'block';
            editBtn.style.display = 'none';

        });

        cancelBtn.addEventListener('click', function () {

            profileView.style.display = 'grid';
            profileEditForm.style.display = 'none';
            editBtn.style.display = 'inline-flex';

        });


        const editAdditionalBtn = document.getElementById('editAdditionalBtn');
        const cancelAdditionalBtn = document.getElementById('cancelAdditionalBtn');

        const additionalView = document.getElementById('additionalView');
        const additionalEditForm = document.getElementById('additionalEditForm');

        editAdditionalBtn.addEventListener('click', function () {

            additionalView.style.display = 'none';
            additionalEditForm.style.display = 'block';
            editAdditionalBtn.style.display = 'none';

        });

        cancelAdditionalBtn.addEventListener('click', function () {

            additionalView.style.display = 'grid';
            additionalEditForm.style.display = 'none';
            editAdditionalBtn.style.display = 'inline-flex';

        });

    });
        document.getElementById('profileImageInput').addEventListener('change', function() {

            if (this.files.length > 0) {
                document.getElementById('profileImageForm').submit();
            }

        });
    </script>
@endsection