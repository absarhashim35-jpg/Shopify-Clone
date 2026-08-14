@extends('Dashboard.master')
@section('Year')
active
@endsection
@section('body')
<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-music"></i>
                Year List
            </span>

            <div class="panel-tools">

                <a class="btn-primary" href="{{ route('Add_Year') }}">
                    <i class="fa-solid fa-plus"></i>
                    Add Year
                </a>

            </div>

        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($years as $y)
                    <tr>
                        <td><span class="id-chip">#{{ $id++ }}</span></td>
                        <td><span class="qty-tag">{{ $y->year_value }}</span></td>
                        <td>
                            <div class="action-wrap">
                                <form action="{{ route('Edit_Year', $y->year_id) }}" method="get">
                                    <button type="submit" class="btn-ghost sm">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                </form>
                                <form action="{{ route('Delete_Year', $y->year_id) }}" method="get">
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
