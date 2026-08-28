<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Language;
use App\Models\Genre;
use App\Models\Artist;
use App\Models\Year;
use App\Models\Album;
use App\Models\Music;
use App\Models\Video;
use App\Models\User;
use App\Models\Rating;
use App\Models\Review;
use App\Models\HeroSlide;

class DashboardController extends Controller
{
    function index()
    {
        $totalMusic = Music::count();
        $totalVideos = Video::count();
        $totalAlbums = Album::count();
        $totalArtists = Artist::count();
        $totalUsers = User::count();

        $musicThisMonth = Music::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $videosThisMonth = Video::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $albumsThisMonth = Album::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $artistsThisMonth = Artist::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $usersThisMonth = User::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        $recentMusic = Music::with(['artist', 'album', 'genre'])->latest()->take(5)->get();

        return view('Dashboard.index', compact(
            'totalMusic',
            'totalVideos',
            'totalAlbums',
            'totalArtists',
            'totalUsers',
            'musicThisMonth',
            'videosThisMonth',
            'albumsThisMonth',
            'artistsThisMonth',
            'usersThisMonth',
            'recentMusic'
        ));
    }

    function add_genre()
    {
        return view('Dashboard.Add-genre');
    }

    public function store_genre(Request $req)
    {
        Genre::create([
            'genre_name' => $req->genre_name,
            'description' => $req->description,
        ]);
        return redirect()->route('Genre');
    }

    function genre()
    {
        $genres = Genre::all();
        return view('Dashboard.genre', compact('genres'));
    }

    function edit_genre($id)
    {
        $genre_edit = Genre::find($id);
        return view('Dashboard.edit-genre', compact('genre_edit'));
    }

    public function update_genre(Request $req, $id)
    {
        $genre = Genre::find($id);
        $genre->update([
            'genre_name' => $req->genre_name,
            'description' => $req->description,
        ]);
        return redirect()->route('Genre');
    }

    public function delete_genre($id)
    {
        $genre = Genre::find($id);
        if ($genre) {
            $genre->delete();
        }
        return redirect()->route('Genre');
    }




    function add_language()
    {
        return view('Dashboard.Add_language');
    }

    public function store_language(Request $req)
    {
        Language::create([
            'language_name' => $req->language_name,
        ]);
        return redirect()->route('Language');
    }


    public function language()
    {
        $lang = Language::all();
        return view('Dashboard.languages', compact('lang'));
    }
    function edit_language($id)
    {
        $language_edit = Language::find($id);
        return view('Dashboard.edit-language', compact('language_edit'));
    }

    public function update_language(Request $req, $id)
    {
        $language = Language::find($id);

        $language->update([
            'language_name' => $req->lang_name,
        ]);

        return redirect()->route('Language');
    }

    public function delete_language($id)
    {
        $language = Language::find($id);

        if ($language) {
            $language->delete();
        }

        return redirect()->route('Language');
    }


    function add_artist()
    {
        return view('Dashboard.add-artist');
    }

    public function store_artist(Request $req)
    {
        $image_path = null;
        if ($req->hasFile('artist_image')) {

            $image = $req->file('artist_image');

            $imageName = $req->artist_name . '_' . time() . '.' . $req->file('artist_image')->getClientOriginalExtension();

            $image->move(
                public_path('Dashboard_Assets/artist_images'),
                $imageName
            );

            $image_path = $imageName;
        }

        Artist::create([
            'artist_name' => $req->artist_name,
            'biography' => $req->biography,
            'artist_image' => $image_path,
        ]);

        return redirect()->route('Artist');
    }

    function artist()
    {
        $artists = Artist::all();
        return view('Dashboard.artist', compact('artists'));
    }

    function edit_artist($id)
    {
        $artist_edit = Artist::find($id);
        return view('Dashboard.edit-artist', compact('artist_edit'));
    }

    public function update_artist(Request $req, $id)
    {

        $artist = Artist::find($id);

        $data = [
            'artist_name' => $req->artist_name,
            'biography' => $req->biography,
        ];

        if ($req->hasFile('artist_image')) {

            $oldImage = public_path(
                'Dashboard_Assets/artist_images/' . $artist->artist_image
            );

            if (file_exists($oldImage)) {
                unlink($oldImage);
            }

            $image = $req->file('artist_image');

            $imageName = str_replace(' ', '_', $req->artist_name) . '_' . time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('Dashboard_Assets/artist_images'), $imageName);

            $data['artist_image'] = $imageName;
        }

        $artist->update($data);

        return redirect()->route('Artist');
    }

    public function delete_artist($id)
    {
        $artist = Artist::find($id);

        if ($artist) {

            if ($artist->artist_image) {
                $imagePath = public_path(
                    'Dashboard_Assets/artist_images/' . $artist->artist_image
                );

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $artist->delete();
        }

        return redirect()->route('Artist');
    }

    function detail_artist($id)
    {
        $artist_detail = Artist::find($id);
        return view('Dashboard.detail-page-artist', compact('artist_detail'));
    }


    function add_year()
    {
        return view('Dashboard.Add-year');
    }

    public function store_year(Request $req)
    {
        $req->validate([
            'year_value' => 'required|integer|digits:4',
        ]);

        Year::create([
            'year_value' => $req->year_value,
        ]);
        return redirect()->route('Year');
    }

    function year()
    {
        $years = Year::all();
        return view('Dashboard.year', compact('years'));
    }

    function edit_year($id)
    {
        $year_edit = Year::find($id);
        return view('Dashboard.Edit-year', compact('year_edit'));
    }

    public function update_year(Request $req, $id)
    {
        $req->validate([
            'year_value' => 'required|integer|digits:4',
        ]);

        $year = Year::find($id);
        $year->update([
            'year_value' => $req->year_value,
        ]);
        return redirect()->route('Year');
    }

    public function delete_year($id)
    {
        $year = Year::find($id);
        if ($year) {
            $year->delete();
        }
        return redirect()->route('Year');
    }

    function add_album()
    {
        $artists = Artist::all();
        return view('Dashboard.Add-album', compact('artists'));
    }

    public function store_album(Request $req)
    {
        $req->validate([
            'artist_id' => 'required|exists:artist,artist_id',
            'album_name' => 'required|string|max:255',
            'release_year' => 'nullable|digits:4',
            'cover_image' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:4096',
        ]);

        $image_path = null;
        if ($req->hasFile('cover_image')) {

            $image = $req->file('cover_image');

            $imageName = str_replace(' ', '_', $req->album_name) . '_' . time() . '.' . $image->getClientOriginalExtension();

            $image->move(
                public_path('Dashboard_Assets/album_images'),
                $imageName
            );

            $image_path = $imageName;
        }

        Album::create([
            'artist_id' => $req->artist_id,
            'album_name' => $req->album_name,
            'cover_image' => $image_path,
            'release_year' => $req->release_year,
            'description' => $req->description,
        ]);

        return redirect()->route('Album');
    }

    function album()
    {
        $albums = Album::with('artist')->get();
        return view('Dashboard.album', compact('albums'));
    }

    function edit_album($id)
    {
        $album_edit = Album::find($id);
        $artists = Artist::all();
        return view('Dashboard.Edit-album', compact('album_edit', 'artists'));
    }

    public function update_album(Request $req, $id)
    {
        $album = Album::find($id);

        $data = [
            'artist_id' => $req->artist_id,
            'album_name' => $req->album_name,
            'release_year' => $req->release_year,
            'description' => $req->description,
        ];

        if ($req->hasFile('cover_image')) {

            if ($album->cover_image) {
                $oldImage = public_path(
                    'Dashboard_Assets/album_images/' . $album->cover_image
                );

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $image = $req->file('cover_image');

            $imageName = str_replace(' ', '_', $req->album_name) . '_' . time() . '.' . $image->getClientOriginalExtension();

            $image->move(
                public_path('Dashboard_Assets/album_images'),
                $imageName
            );

            $data['cover_image'] = $imageName;
        }

        $album->update($data);

        return redirect()->route('Album');
    }

    public function delete_album($id)
    {
        $album = Album::find($id);

        if ($album) {

            if ($album->cover_image) {
                $imagePath = public_path('Dashboard_Assets/album_images/' . $album->cover_image);

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $album->delete();
        }

        return redirect()->route('Album');
    }

    function detail_album($id)
    {
        $album_detail = Album::with('artist')->find($id);
        return view('Dashboard.Detail-page-album', compact('album_detail'));
    }

    function add_music()
    {
        $artists = Artist::all();
        $albums = Album::all();
        $genres = Genre::all();
        $languages = Language::all();
        $years = Year::all();
        return view('Dashboard.add-music', compact('artists', 'albums', 'genres', 'languages', 'years'));
    }

    public function store_music(Request $req)
    {
        $req->validate([
            'artist_id' => 'required|exists:artist,artist_id',
            'album_id' => 'nullable|exists:album,album_id',
            'genre_id' => 'required|exists:genres,genre_id',
            'language_id' => 'required|exists:language,language_id',
            'year_id' => 'required|exists:years,year_id',
            'title' => 'required|string|max:255',
            'music_file' => 'required|file|mimes:mp3,wav,ogg,m4a|max:102400',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:4096',
        ]);


        if ($req->hasFile('music_file')) {

            $music = $req->file('music_file');

            $musicName = str_replace(' ', '_', $req->title) . '_' . time() . '.' . $music->getClientOriginalExtension();

            $music->move(
                public_path('Dashboard_Assets/music'),
                $musicName
            );

            $music_path = $musicName;
        }

        if ($req->hasFile('thumbnail')) {

            $thumbnail = $req->file('thumbnail');

            $thumbnailName = str_replace(' ', '_', $req->title) . '_' . time() . '_thumb.' . $thumbnail->getClientOriginalExtension();

            $thumbnail->move(
                public_path('Dashboard_Assets/music_thumbnails'),
                $thumbnailName
            );

            $thumb_path = $thumbnailName;
        }

        Music::create([
            'artist_id' => $req->artist_id,
            'album_id' => $req->album_id ?: null,
            'genre_id' => $req->genre_id,
            'language_id' => $req->language_id,
            'year_id' => $req->year_id,
            'title' => $req->title,
            'description' => $req->description,
            'thumbnail' => $thumb_path,
            'music_file' => $music_path,
        ]);

        return redirect()->route('Music');
    }

    function music()
    {
        $musics = Music::with(['artist', 'album', 'genre', 'language', 'year'])->get();
        return view('Dashboard.music', compact('musics'));
    }

    function edit_music($id)
    {
        $music_edit = Music::find($id);
        $artists = Artist::all();
        $albums = Album::all();
        $genres = Genre::all();
        $languages = Language::all();
        $years = Year::all();
        return view('Dashboard.Edit-music-page', compact('music_edit', 'artists', 'albums', 'genres', 'languages', 'years'));
    }

    public function update_music(Request $req, $id)
    {
        $req->validate([
            'artist_id' => 'required|exists:artist,artist_id',
            'album_id' => 'nullable|exists:album,album_id',
            'genre_id' => 'required|exists:genres,genre_id',
            'language_id' => 'required|exists:language,language_id',
            'year_id' => 'required|exists:years,year_id',
            'title' => 'required|string|max:255',
            'music_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a|max:20480',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:4096',
        ]);

        $music = Music::findOrFail($id);

        $data = [
            'artist_id' => $req->artist_id,
            'album_id' => $req->album_id ?: null,
            'genre_id' => $req->genre_id,
            'language_id' => $req->language_id,
            'year_id' => $req->year_id,
            'title' => $req->title,
            'description' => $req->description,
            'total_views' => $req->total_views ?: 0,
        ];

        if ($req->hasFile('music_file')) {

            if (!empty($music->music_file)) {

                $oldMusic = public_path(
                    'Dashboard_Assets/music/' . basename($music->music_file)
                );

                if (file_exists($oldMusic)) {
                    unlink($oldMusic);
                }
            }

            $file = $req->file('music_file');

            $musicName = str_replace(' ', '_', $req->title)
                . '_' . time()
                . '.' . $file->getClientOriginalExtension();

            $file->move(
                public_path('Dashboard_Assets/music'),
                $musicName
            );

            $data['music_file'] = $musicName;
        }

        if ($req->hasFile('thumbnail')) {

            if (!empty($music->thumbnail)) {

                $oldThumbnail = public_path(
                    'Dashboard_Assets/music_thumbnails/' . basename($music->thumbnail)
                );

                if (file_exists($oldThumbnail)) {
                    unlink($oldThumbnail);
                }
            }

            $thumbnail = $req->file('thumbnail');

            $thumbnailName = str_replace(' ', '_', $req->title)
                . '_' . time()
                . '_thumb.'
                . $thumbnail->getClientOriginalExtension();

            $thumbnail->move(
                public_path('Dashboard_Assets/music_thumbnails'),
                $thumbnailName
            );

            $data['thumbnail'] = $thumbnailName;
        }

        $music->update($data);

        return redirect()->route('Music');
    }

    public function delete_music($id)
    {
        $music = Music::find($id);

        if ($music) {

            if ($music->music_file) {
                $musicFile = public_path(
                    'Dashboard_Assets/music/' . basename($music->music_file)
                );

                if (file_exists($musicFile)) {
                    unlink($musicFile);
                }
            }

            if ($music->thumbnail) {
                $thumbnailFile = public_path(
                    'Dashboard_Assets/music_thumbnails/' . basename($music->thumbnail)
                );

                if (file_exists($thumbnailFile)) {
                    unlink($thumbnailFile);
                }
            }

            $music->delete();
        }

        return redirect()->route('Music');
    }

    function detail_music($id)
    {
        $music_detail = Music::with(['artist', 'album', 'genre', 'language', 'year'])->find($id);
        return view('Dashboard.Detail-page-music', compact('music_detail'));
    }


    function add_video()
    {
        $artists = Artist::all();
        $albums = Album::all();
        $genres = Genre::all();
        $languages = Language::all();
        $years = Year::all();
        return view('Dashboard.Add-video', compact('artists', 'albums', 'genres', 'languages', 'years'));
    }

    public function store_video(Request $req)
    {
        $req->validate([
            'artist_id' => 'required|exists:artist,artist_id',
            'album_id' => 'nullable|exists:album,album_id',
            'genre_id' => 'required|exists:genres,genre_id',
            'language_id' => 'required|exists:language,language_id',
            'year_id' => 'required|exists:years,year_id',
            'title' => 'required|string|max:255',
            'video_file' => 'required|file|mimes:mp4,webm,mov,avi|max:102400',
            'thumnail_video' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:4096',
            'description' => 'nullable|string',
            'total_view' => 'nullable|integer',
        ]);

        $video_path = null;
        $thumb_path = null;

        if ($req->hasFile('video_file')) {

            $video = $req->file('video_file');

            $videoName = str_replace(' ', '_', $req->title)
                . '_' . time()
                . '.' . $video->getClientOriginalExtension();

            $video->move(
                public_path('Dashboard_Assets/video'),
                $videoName
            );

            $video_path = $videoName;
        }

        if ($req->hasFile('thumnail_video')) {

            $thumbnail = $req->file('thumnail_video');

            $thumbnailName = str_replace(' ', '_', $req->title)
                . '_' . time()
                . '_thumb.'
                . $thumbnail->getClientOriginalExtension();

            $thumbnail->move(
                public_path('Dashboard_Assets/video_thumbnails'),
                $thumbnailName
            );

            $thumb_path = $thumbnailName;
        }

        Video::create([
            'artist_id' => $req->artist_id,
            'album_id' => $req->album_id ?: null,
            'genre_id' => $req->genre_id,
            'language_id' => $req->language_id,
            'year_id' => $req->year_id,
            'title' => $req->title,
            'video_file' => $video_path,
            'thumnail_video' => $thumb_path,
            'description' => $req->description,
            'total_view' => $req->total_view ?: 0,
        ]);

        return redirect()->route('Video');
    }

    function video()
    {
        $videos = Video::with(['artist', 'album', 'genre', 'language', 'year'])->get();
        return view('Dashboard.video', compact('videos'));
    }

    function edit_video($id)
    {
        $video_edit = Video::find($id);
        $artists = Artist::all();
        $albums = Album::all();
        $genres = Genre::all();
        $languages = Language::all();
        $years = Year::all();
        return view('Dashboard.Edit-video-page', compact('video_edit', 'artists', 'albums', 'genres', 'languages', 'years'));
    }

    public function update_video(Request $req, $id)
    {
        $req->validate([
            'artist_id' => 'required|exists:artist,artist_id',
            'album_id' => 'nullable|exists:album,album_id',
            'genre_id' => 'required|exists:genres,genre_id',
            'language_id' => 'required|exists:language,language_id',
            'year_id' => 'required|exists:years,year_id',
            'title' => 'required|string|max:255',
            'video_file' => 'nullable|file|mimes:mp4,webm,mov,avi|max:102400',
            'thumnail_video' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:4096',
            'description' => 'nullable|string',
            'total_view' => 'nullable|integer',
        ]);

        $video = Video::find($id);

        if (!$video) {
            return redirect()->route('Video');
        }

        $data = [
            'artist_id' => $req->artist_id,
            'album_id' => $req->album_id ?: null,
            'genre_id' => $req->genre_id,
            'language_id' => $req->language_id,
            'year_id' => $req->year_id,
            'title' => $req->title,
            'description' => $req->description,
            'total_view' => $req->total_view ?: 0,
        ];

        if ($req->hasFile('video_file')) {

            if ($video->video_file) {

                $oldVideo = public_path(
                    'Dashboard_Assets/video/' . $video->video_file
                );

                if (file_exists($oldVideo)) {
                    unlink($oldVideo);
                }
            }

            $file = $req->file('video_file');

            $videoName = str_replace(' ', '_', $req->title)
                . '_' . time()
                . '.' . $file->getClientOriginalExtension();

            $file->move(
                public_path('Dashboard_Assets/video'),
                $videoName
            );

            $data['video_file'] = $videoName;
        }

        if ($req->hasFile('thumnail_video')) {

            if ($video->thumnail_video) {

                $oldThumbnail = public_path(
                    'Dashboard_Assets/video_thumbnails/' . $video->thumnail_video
                );

                if (file_exists($oldThumbnail)) {
                    unlink($oldThumbnail);
                }
            }

            $thumbnail = $req->file('thumnail_video');

            $thumbnailName = str_replace(' ', '_', $req->title)
                . '_' . time()
                . '_thumb.'
                . $thumbnail->getClientOriginalExtension();

            $thumbnail->move(
                public_path('Dashboard_Assets/video_thumbnails'),
                $thumbnailName
            );

            $data['thumnail_video'] = $thumbnailName;
        }

        $video->update($data);

        return redirect()->route('Video');
    }

    public function delete_video($id)
    {
        $video = Video::find($id);

        if ($video) {

            if ($video->video_file) {
                $videoPath = public_path('Dashboard_Assets/video/' . $video->video_file);

                if (file_exists($videoPath)) {
                    unlink($videoPath);
                }
            }

            if ($video->thumnail_video) {
                $thumbnailPath = public_path('Dashboard_Assets/video_thumbnails/' . $video->thumnail_video);

                if (file_exists($thumbnailPath)) {
                    unlink($thumbnailPath);
                }
            }

            $video->delete();
        }

        return redirect()->route('Video');
    }

    function detail_video($id)
    {
        $video_detail = Video::with(['artist', 'album', 'genre', 'language', 'year'])->find($id);
        return view('Dashboard.Detail-page-video', compact('video_detail'));
    }

    function add_user()
    {
        return view('Dashboard.Add-user');
    }

    public function store_user(Request $req)
    {
        $req->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'role' => 'required|string',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $image_path = null;

        if ($req->hasFile('profile_image')) {

            $image = $req->file('profile_image');

            $imageName = str_replace(' ', '_', $req->fullname) . '_' . time() . '.' . $image->getClientOriginalExtension();

            $image->move(
                public_path('Dashboard_Assets/user_images'),
                $imageName
            );

            $image_path = 'Dashboard_Assets/user_images/' . $imageName;
        }

        User::create([
            'fullname' => $req->fullname,
            'email' => $req->email,
            'phone' => $req->phone,
            'address' => $req->address,
            'gender' => $req->gender,
            'password' => Hash::make($req->password),
            'role' => $req->role,
            'profile_image' => $image_path,
        ]);

        return redirect()->route('User');
    }

    function user()
    {
        $users = User::all();
        return view('Dashboard.user', compact('users'));
    }

    function edit_user($id)
    {
        $user_edit = User::find($id);
        return view('Dashboard.Edit-user', compact('user_edit'));
    }

    public function update_user(Request $req, $id)
    {
        $user = User::find($id);

        $req->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'role' => 'required|string',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data = [
            'fullname' => $req->fullname,
            'email' => $req->email,
            'phone' => $req->phone,
            'address' => $req->address,
            'gender' => $req->gender,
            'role' => $req->role,
        ];

        if ($req->filled('password')) {
            $data['password'] = Hash::make($req->password);
        }

        if ($req->hasFile('profile_image')) {

            if ($user->profile_image) {
                $oldImage = public_path($user->profile_image);
                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $image = $req->file('profile_image');

            $imageName = str_replace(' ', '_', $req->fullname) . '_' . time() . '.' . $image->getClientOriginalExtension();

            $image->move(
                public_path('Dashboard_Assets/user_images'),
                $imageName
            );

            $data['profile_image'] = 'Dashboard_Assets/user_images/' . $imageName;
        }

        $user->update($data);

        return redirect()->route('User');
    }

    public function delete_user($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
        }
        return redirect()->route('User');
    }

    function detail_user($id)
    {
        $user_detail = User::find($id);
        return view('Dashboard.Detail-user', compact('user_detail'));
    }

    function rating()
    {
        $ratings = Rating::with('user')->get();
        return view('Dashboard.rating', compact('ratings'));
    }

    public function delete_rating($id)
    {
        $rating = Rating::find($id);
        if ($rating) {
            $rating->delete();
        }
        return redirect()->route('Rating');
    }

    function review()
    {
        $reviews = Review::with('user')->get();
        return view('Dashboard.review', compact('reviews'));
    }

    public function delete_review($id)
    {
        $review = Review::find($id);
        if ($review) {
            $review->delete();
        }
        return redirect()->route('Review');
    }

    function add_slide()
    {
        $videos = Video::all();
        return view('Dashboard.Add-slide', compact('videos'));
    }
    function slider()
    {
        $slides = HeroSlide::with('video')->orderBy('sort_order')->get();
        return view('Dashboard.slider', compact('slides'));
    }
    public function store_slide(Request $req)
    {
        $req->validate([
            'badge' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,avif|max:4096',
            'video_id' => 'nullable|exists:video,video_id',
        ]);

        $image = $req->file('image');
        $imageName = str_replace(' ', '_', $req->title) . '_' . time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('Dashboard_Assets/slider_images'), $imageName);

        HeroSlide::create([
            'badge' => $req->badge,
            'title' => $req->title,
            'artist' => $req->artist,
            'description' => $req->description,
            'image' => $imageName,
            'video_id' => $req->video_id ?: null,
            'sort_order' => $req->sort_order ?: 0,
        ]);

        return redirect()->route('Slider');
    }

    function edit_slide($id)
    {
        $slide_edit = HeroSlide::find($id);
        $videos = Video::all();
        return view('Dashboard.Edit-slide', compact('slide_edit', 'videos'));
    }

    public function update_slide(Request $req, $id)
    {
        $req->validate([
            'badge' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:4096',
            'video_id' => 'nullable|exists:video,video_id',
        ]);

        $slide = HeroSlide::find($id);

        $data = [
            'badge' => $req->badge,
            'title' => $req->title,
            'artist' => $req->artist,
            'description' => $req->description,
            'video_id' => $req->video_id ?: null,
            'sort_order' => $req->sort_order ?: 0,
        ];

        if ($req->hasFile('image')) {
            if ($slide->image) {
                $oldImage = public_path('Dashboard_Assets/slider_images/' . $slide->image);
                if (file_exists($oldImage)) unlink($oldImage);
            }

            $image = $req->file('image');
            $imageName = str_replace(' ', '_', $req->title) . '_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('Dashboard_Assets/slider_images'), $imageName);
            $data['image'] = $imageName;
        }

        $slide->update($data);

        return redirect()->route('Slider');
    }
    public function delete_slide($id)
    {
        $slide = HeroSlide::find($id);

        if ($slide) {

            if ($slide->image) {
                $imagePath = public_path('Dashboard_Assets/slider_images/' . $slide->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $slide->delete();
        }

        return redirect()->route('Slider');
    }
}
