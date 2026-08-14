@extends('Dashboard.master')
@section('Music')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Music Library
            </span>

            <div class="panel-tools">

                <a class="btn-primary" href="{{ route('Add_Music') }}">
                    <i class="fa-solid fa-plus"></i>
                    Add Music
                </a>

            </div>

        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Music</th>
                        <th>Artist</th>
                        <th>Album</th>
                        <th>Genre</th>
                        <th>Language</th>
                        <th>Year</th>
                        <th>Views</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($musics as $m)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>

                        <td>
                            <div class="prod-cell">
                                <div class="prod-img">
                                    @if($m->thumbnail)
                                        <img src="{{ asset('Dashboard_Assets/music_thumbnails/'.$m->thumbnail) }}" alt="">
                                    @else
                                        <img src="{{ asset('Dashboard_Assets/images/no-image.svg') }}" alt="">
                                    @endif
                                </div>
                                {{ $m->title }}
                            </div>
                        </td>

                        <td>{{ $m->artist->artist_name ?? '-' }}</td>
                        <td><span class="badge-cat">{{ $m->album->album_name ?? '-' }}</span></td>
                        <td>{{ $m->genre->genre_name ?? '-' }}</td>
                        <td>{{ $m->language->language_name ?? '-' }}</td>
                        <td>{{ $m->year->year_value ?? '-' }}</td>
                        <td><span class="qty-tag">{{ $m->total_views }}</span></td>

                        <td>
                            <div class="action-wrap">
                                <a href="{{ route('Detail_Music', $m->music_id) }}" class="btn-ghost sm"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('Edit-Music', $m->music_id) }}" class="btn-ghost sm"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('Delete_Music', $m->music_id) }}" method="get" style="display:inline">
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
