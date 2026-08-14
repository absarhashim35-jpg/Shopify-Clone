@extends('Dashboard.master')
@section('Review')
active
@endsection
@section('body')

<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Review List
            </span>

            <div class="panel-tools">

                <form class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Search reviews...">
                </form>



            </div>

        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>User Name</th>
                        <th>Type</th>
                        <th>Review</th>
                        <th>Action</th>

                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($reviews as $rv)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>


                        <td>{{ $rv->user->fullname ?? '-' }}</td>

                        <td><span class="qty-tag">{{ ucfirst($rv->content_type) }}</span></td>
                        <td>{{ $rv->review_text }}</td>
                        <td>
                            <div class="action-wrap">

                                <form action="{{ route('Delete_Review', $rv->review_id) }}" method="get">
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
