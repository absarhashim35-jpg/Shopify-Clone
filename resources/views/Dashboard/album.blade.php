@extends('Dashboard.master')
@section('Album')
active
@endsection
@section('body')

<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Album List
            </span>

            <div class="panel-tools">

                <a class="btn-primary" href="{{ route('Add_Album') }}">
                    <i class="fa-solid fa-plus"></i>
                    Add Album
                </a>

            </div>

        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Artist Name</th>
                        <th>Album Name</th>
                        <th>Album Image</th>
                        <th>Release Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($albums as $al)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>
                        <td>{{ $al->artist->artist_name ?? '-' }}</td>
                        <td>{{ $al->album_name }}</td>
                        <td>
                            <div class="prod-cell">
                                <div class="prod-img">
                                    @if($al->cover_image)
                                        <img src="{{ asset('Dashboard_Assets/music_thumbnails'.$al->cover_image) }}" alt="">
                                    @else
                                        <img src="{{ asset('Dashboard_Assets/images/no-image.svg') }}" alt="">
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td><span class="qty-tag">{{ $al->release_year }}</span></td>

                        <td>
                            <div class="action-wrap">
                                <a href="{{ route('Detail_Album', $al->album_id) }}" class="btn-ghost sm"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('Edit_Album', $al->album_id) }}" class="btn-ghost sm"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('Delete_Album', $al->album_id) }}" method="get" style="display:inline">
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
