@extends('Dashboard.master')
@section('Video')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Video Library
            </span>

            <div class="panel-tools">

                <a class="btn-primary" href="{{ route('Add_Video') }}">
                    <i class="fa-solid fa-plus"></i>
                    Add Video
                </a>

            </div>

        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Video</th>
                        <th>Artist</th>
                        <th>Album</th>
                        <th>Genre</th>
                        <th>Language</th>
                        <th>Views</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($videos as $v)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>

                        <td>
                            <div class="prod-cell">
                                <div class="prod-img">
                                    @if($v->thumnail_video)
                                        <img src="{{ asset('Dashboard_Assets/video_thumbnails/'.$v->thumnail_video) }}" alt="">
                                    @else
                                        <img src="{{ asset('Dashboard_Assets/images/no-image.svg') }}" alt="">
                                    @endif
                                </div>
                                {{ $v->title }}
                            </div>
                        </td>

                        <td>{{ $v->artist->artist_name ?? '-' }}</td>
                        <td><span class="badge-cat">{{ $v->album->album_name ?? '-' }}</span></td>
                        <td>{{ $v->genre->genre_name ?? '-' }}</td>
                        <td>{{ $v->language->language_name ?? '-' }}</td>
                        <td><span class="qty-tag">{{ $v->total_view }}</span></td>

                        <td>
                            <div class="action-wrap">
                                <a href="{{ route('Detail_Video', $v->video_id) }}" class="btn-ghost sm"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('Edit_Video', $v->video_id) }}" class="btn-ghost sm"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('Delete_Video', $v->video_id) }}" method="get" style="display:inline">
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
