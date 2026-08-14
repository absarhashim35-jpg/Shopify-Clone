@extends('Dashboard.master')
@section('User')
active
@endsection
@section('body')

<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                User List
            </span>

            <div class="panel-tools">

                <a class="btn-primary" href="{{ route('Add_User') }}">
                    <i class="fa-solid fa-plus"></i>
                    Add User
                </a>

            </div>

        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Profile Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($users as $u)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>

                        <td>{{ $u->fullname }}</td>
                        <td>{{ $u->email }}</td>

                        <td><span class="qty-tag">{{ ucfirst($u->role) }}</span></td>

                        <td>
                            <div class="prod-cell">
                                <div class="prod-img">
                                    @if($u->profile_image)
                                        <img src="{{ asset('storage/'.$u->profile_image) }}" alt="">
                                    @else
                                        <img src="{{ asset('Dashboard_Assets/images/no-image.svg') }}" alt="">
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="action-wrap">
                                <a href="{{ route('Detail_User', $u->user_id) }}" class="btn-ghost sm"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('Edit_User', $u->user_id) }}" class="btn-ghost sm"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('Delete_User', $u->user_id) }}" method="get" style="display:inline">
                                    <button type="submit" class="btn-ghost sm danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
@endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
