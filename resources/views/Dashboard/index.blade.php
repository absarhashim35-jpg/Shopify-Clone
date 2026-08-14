@extends('Dashboard.master')
@section('index')
active
@endsection
@section('body')

  <div class="page-body">


    <div class="stats-row">

    <div class="stat-card sc-indigo">
        <div class="stat-icon-wrap">
            <i class="fa-solid fa-music"></i>
        </div>
        <div class="stat-num">{{ number_format($totalMusic) }}</div>
        <div class="stat-label">Total Music</div>
        <div class="stat-trend up">
            <i class="fa-solid fa-arrow-trend-up"></i> +{{ $musicThisMonth }} this month
        </div>
    </div>

    <div class="stat-card sc-emerald">
        <div class="stat-icon-wrap">
            <i class="fa-solid fa-film"></i>
        </div>
        <div class="stat-num">{{ number_format($totalVideos) }}</div>
        <div class="stat-label">Total Videos</div>
        <div class="stat-trend up">
            <i class="fa-solid fa-arrow-trend-up"></i> +{{ $videosThisMonth }} this month
        </div>
    </div>

    <div class="stat-card sc-amber">
        <div class="stat-icon-wrap">
            <i class="fa-solid fa-compact-disc"></i>
        </div>
        <div class="stat-num">{{ number_format($totalAlbums) }}</div>
        <div class="stat-label">Total Albums</div>
        <div class="stat-trend up">
            <i class="fa-solid fa-arrow-trend-up"></i> +{{ $albumsThisMonth }} new albums
        </div>
    </div>

    <div class="stat-card sc-rose">
        <div class="stat-icon-wrap">
            <i class="fa-solid fa-microphone"></i>
        </div>
        <div class="stat-num">{{ number_format($totalArtists) }}</div>
        <div class="stat-label">Total Artists</div>
        <div class="stat-trend up">
            <i class="fa-solid fa-arrow-trend-up"></i> +{{ $artistsThisMonth }} new artists
        </div>
    </div>

    <div class="stat-card sc-purple">
        <div class="stat-icon-wrap">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-num">{{ number_format($totalUsers) }}</div>
        <div class="stat-label">Total Users</div>
        <div class="stat-trend up">
            <i class="fa-solid fa-user-plus"></i> +{{ $usersThisMonth }} new users
        </div>
    </div>

</div>

    <div class="panel">
      <div class="panel-header">
        <span class="panel-title"><i class="bi bi-clock-history"></i> Recent Products</span>
        <a class="btn-ghost" href="{{ route('Music') }}">View all <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="tbl-wrap">
      <table class="dtable">
    <thead>
        <tr>
            <th>Music</th>
            <th>Artist</th>
            <th>Album</th>
            <th>Genre</th>
            <th>Views</th>
            <th>Duration</th>
        </tr>
    </thead>

    <tbody>

        @forelse ($recentMusic as $m)
        <tr>
            <td>
                <div class="prod-cell">
                    <div class="prod-img">
                        @if($m->thumbnail)
                            <img src="{{ asset('storage/'.$m->thumbnail) }}" alt="">
                        @else
                            <img src="{{ asset('Dashboard_Assets/images/no-image.svg') }}" alt="">
                        @endif
                    </div>

                    <div class="prod-info">
                        <strong>{{ $m->title }}</strong>
                        <span>#MUS-{{ str_pad($m->music_id, 3, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </td>

            <td>{{ $m->artist->artist_name ?? '-' }}</td>

            <td>
                <span class="badge-cat">{{ $m->album->album_name ?? '-' }}</span>
            </td>

            <td>{{ $m->genre->genre_name ?? '-' }}</td>

            <td>
                <span class="qty-tag">{{ number_format($m->total_views) }}</span>
            </td>

            <td>
                <span class="price-mono">
                    @if($m->duration)
                        {{ sprintf('%02d:%02d', intdiv($m->duration, 60), $m->duration % 60) }}
                    @else
                        -
                    @endif
                </span>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center; padding:24px;">No music added yet.</td>
        </tr>
        @endforelse

    </tbody>
</table>
      </div>
    </div>

  </div>
</div>
    
@endsection