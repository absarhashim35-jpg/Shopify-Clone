@extends('Dashboard.master')
@section('language')
active
@endsection
@section('body')

<div class="page-body">

    <div class="panel">
        <div class="panel-header">
            <span class="panel-title">
                <i class="fa-solid fa-layer-group"></i> Lanuages
            </span>

            <div class="panel-tools">
                <a class="btn-primary" href="{{route('Add_Language')}}">
                    <i class="fa-solid fa-plus"></i>
                    Add Lanuage
                </a>
            </div>
        </div>

        <div class="tbl-wrap">

            <table class="dtable">

                <thead>
                    <tr>
                        <th width="60">#ID</th>
                        <th>Launuage Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
@php
    $id = 1;
@endphp
@foreach ($lang as $languages )
                    <tr>
                        <td><span class="id-chip">{{$id++}}</span></td>
                        <td><strong>{{$languages->language_name}}</strong></td>
                        <td>
                            <div class="action-wrap" >
                                <form action="{{route('Edit_Language',$languages->language_id)}}" method="get">
                                    <button type="submit" class="btn-ghost sm">
                                     <i class="fa-solid fa-pen"></i>
</button>

                                </form>
                                 <form action="{{route('Delete_Language',$languages->language_id)}}" method="get">
                                    <button type="submit" class="btn-ghost sm">
                                     <i class="fa-solid fa-trash    "></i>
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
