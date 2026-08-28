@extends('Dashboard.master')
@section('Genre')
    active
@endsection
@section('body')
    <div class="page-body">

        <div class="panel">
            <div class="panel-header">
                <span class="panel-title">
                    <i class="fa-solid fa-layer-group"></i> Genres
                </span>

                <div class="panel-tools">
                    <a class="btn-primary" href="{{ route('Add_Genre') }}">
                        <i class="fa-solid fa-plus"></i>
                        Add Genre
                    </a>
                </div>
            </div>

            <div class="tbl-wrap">

                <table class="dtable">

                    <thead>
                        <tr>
                            <th width="60">#ID</th>
                            <th>Genre Name</th>
                            <th class="hide">Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $id = 1;
                        @endphp
                        @foreach ($genres as $g)
                            <tr>
                                <td><span class="id-chip">#{{ $id++ }}</span></td>
                                <td><strong>{{ $g->genre_name }}</strong></td>
                                <td class="hide">{{ $g->description }}</td>
                                <td>
                                    <div class="action-wrap">
                                        <form action="{{ route('Edit_Genre', $g->genre_id) }}" method="get">
                                            <button type="submit" class="btn-ghost sm">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('Delete_Genre', $g->genre_id) }}" method="get">
                                            <button type="submit" class="btn-ghost sm danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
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
