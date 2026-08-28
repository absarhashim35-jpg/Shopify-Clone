@extends('Dashboard.master')

@section('Slider')
active
@endsection

@section('body')

<div class="page-body">

    <div class="panel">

        <div class="panel-header">

            <span class="panel-title">
                <i class="fa-solid fa-images"></i>
                Hero Slider
            </span>

            <div class="panel-tools">

                <a class="btn-primary" href="{{ route('Add_Slide') }}">
                    <i class="fa-solid fa-plus"></i>
                    Add Slide
                </a>

            </div>

        </div>


        <div class="tbl-wrap">

            <table class="dtable">

                <thead>

                    <tr>

                        <th>#ID</th>

                        <th>Slide</th>

                        <th>Badge</th>

                        <th>Title</th>

                        <th>Artist</th>

                        <th>Video</th>

                        <th>Sort Order</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                    @php
                        $id = 1;
                    @endphp


                    @forelse ($slides as $slide)

                        <tr>

                            {{-- ID --}}

                            <td>
                                <span class="id-chip">
                                    #{{ $id++ }}
                                </span>
                            </td>


                            {{-- SLIDE IMAGE + TITLE --}}

                            <td>

                                <div class="prod-cell">

                                    <div class="prod-img">

                                        @if($slide->image)

                                            <img
                                                src="{{ asset('Dashboard_Assets/slider_images/' . $slide->image) }}"
                                                alt="{{ $slide->title }}"
                                            >

                                        @else

                                            <img
                                                src="{{ asset('Dashboard_Assets/images/no-image.svg') }}"
                                                alt=""
                                            >

                                        @endif

                                    </div>

                                    {{ $slide->title }}

                                </div>

                            </td>


                            {{-- BADGE --}}

                            <td>

                                <span class="badge-cat">
                                    {{ $slide->badge }}
                                </span>

                            </td>


                            {{-- TITLE --}}

                            <td>

                                {{ $slide->title }}

                            </td>


                            {{-- ARTIST --}}

                            <td>

                                {{ $slide->artist ?? '-' }}

                            </td>


                            {{-- VIDEO --}}

                            <td>

                                @if($slide->video)

                                    <span class="badge-cat">
                                        <i class="fa-solid fa-video"></i>
                                        {{ $slide->video->title }}
                                    </span>

                                @else

                                    <span style="color:#888;">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- SORT ORDER --}}

                            <td>

                                <span class="qty-tag">
                                    {{ $slide->sort_order }}
                                </span>

                            </td>


                            {{-- ACTIONS --}}

                            <td>

                                <div class="action-wrap">

                                    <a
                                        href="{{ route('Edit_Slide', $slide->slide_id) }}"
                                        class="btn-ghost sm"
                                        title="Edit"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    <form
                                        action="{{ route('Delete_Slide', $slide->slide_id) }}"
                                        method="get"
                                        style="display:inline"
                                    >

                                        <button
                                            type="submit"
                                            class="btn-ghost sm danger"
                                            onclick="return confirm('Delete this slide?')"
                                            title="Delete"
                                        >

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" style="text-align:center;padding:30px;">

                                No slides added yet.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection