@extends('Dashboard.master')
@section('Rating')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Rating List
            </span>

            <div class="panel-tools">

                <form class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Rating User">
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
                        <th>Rating</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($ratings as $r)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>
                        <td><span class="id-chip">{{ $r->user->fullname ?? '-' }}</span></td>
                        <td><span class="qty-tag">{{ ucfirst($r->content_type) }}</span></td>
                        <td><span class="id-chip">{{ $r->rating_value }}</span></td>
                        <td>
                            <div class="action-wrap">
                                <form action="{{ route('Delete_Rating', $r->rating_id) }}" method="get">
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
