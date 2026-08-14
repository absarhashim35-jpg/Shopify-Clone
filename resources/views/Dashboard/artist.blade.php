@extends('Dashboard.master')
@section('Artist')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Artist List
            </span>

            <div class="panel-tools">

                <a class="btn-primary" href="{{ route('Add_Artist') }}">
                    <i class="fa-solid fa-plus"></i>
                    Add Artist
                </a>

            </div>

        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Artist Name</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($artists as $a)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>
                        <td>{{ $a->artist_name }}</td>
                        <td>
                            <div class="prod-cell">
                                <div class="prod-img">
                                    @if($a->artist_image)
                                        <img src="{{ asset('Dashboard_Assets/artist_images/'.$a->artist_image) }}" alt="">
                                    @else
                                        <img src="{{ asset('Dashboard_Assets/images/no-image.svg') }}" alt="">
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="action-wrap">
                                <a href="{{ route('Detail_Artist', $a->artist_id) }}" class="btn-ghost sm"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('Edit_Artist', $a->artist_id) }}" class="btn-ghost sm"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('Delete_Artist', $a->artist_id) }}" method="get" style="display:inline">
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
