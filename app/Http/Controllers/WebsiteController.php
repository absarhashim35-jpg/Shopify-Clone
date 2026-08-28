<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\HeroSlide;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\ProblemReportMail;
use Illuminate\Support\Facades\Mail;

class WebsiteController extends Controller
{
    public function index()
    {
        $songs = Music::latest()->take(5)->get();
        $videos = Video::latest()->take(5)->get();
        $albums = Album::latest()->take(5)->get();
        $genres = Genre::withCount(['music', 'videos'])->latest()->take(8)->get();
        $musics = Music::all();
        $videosall = Video::all();
        $slides = HeroSlide::with('video.artist')->orderBy('sort_order')->get();
        $artists = Artist::withCount(['musics', 'videos'])->latest()->take(8)->get();
        $years = Year::withCount(['music', 'videos'])->orderBy('year_value', 'desc')->take(8)->get();

        return view('Website.index', compact('songs', 'videos', 'musics', 'videosall', 'albums', 'artists', 'genres', 'years','slides'));
    }

    public function website_login()
    {
        return view('Website.login');
    }

    public function albums()
    {
        $albums = Album::with('artist')->latest()->get();

        $artists = Artist::all();

        $years = Album::whereNotNull('release_year')
            ->distinct()
            ->orderBy('release_year', 'desc')
            ->pluck('release_year');

        $musics = Music::with('artist')->get();

        $videosall = Video::with('artist')->get();

        return view('Website.albums', compact(
            'albums',
            'artists',
            'years',
            'musics',
            'videosall'
        ));
    }

    public function videos()
    {
        $videos    = Video::with(['artist', 'genre', 'year', 'language'])->latest()->get();
        $genres    = Genre::all();
        $years     = Year::all();
        $languages = Language::all();

        return view('Website.videos', compact('videos', 'genres', 'years', 'languages'));
    }

    public function profile()
    {
        return view('Website.profile');
    }

    public function music()
    {
        $musics = Music::with(['artist', 'album', 'genre', 'language', 'year'])->latest()->get();
        $genres = Genre::all();
        $years = Year::all();
        $languages = Language::all();
        return view('Website.music', compact('musics', 'genres', 'years', 'languages'));
    }

    public function faq()
    {
        return view('Website.faq');
    }

    public function artists()
    {
        $artists = Artist::all();
        return view('Website.artists', compact('artists'));
    }

    public function artist($id)
    {
        $artist = Artist::with(['musics', 'albums', 'videos'])->findOrFail($id);

        $songs = $artist->musics;
        $albums = $artist->albums;
        $videos = $artist->videos;

        return view('Website.artist', compact('artist', 'songs', 'albums', 'videos'))->with([
            'musics'    => $songs,
            'videosall' => $videos,
        ]);
    }

    public function helpCenter()
    {
        return view('Website.help-center');
    }

    public function support()
    {
        return view('Website.support');
    }

    public function terms()
    {
        return view('Website.terms');
    }

    public function genre($id)
    {
        $genre = Genre::findOrFail($id);

        $songs = Music::with(['artist', 'album'])
            ->where('genre_id', $id)
            ->latest()
            ->get();

        $videos = Video::with(['artist', 'album'])
            ->where('genre_id', $id)
            ->latest()
            ->get();

        return view('Website.genre', compact('genre', 'songs', 'videos'))->with([
            'musics'    => $songs,
            'videosall' => $videos,
        ]);
    }

    public function year($id)
    {
        $year = Year::findOrFail($id);

        $songs = Music::with(['artist', 'album'])
            ->where('year_id', $id)
            ->latest()
            ->get();

        $videos = Video::with(['artist', 'album'])
            ->where('year_id', $id)
            ->latest()
            ->get();

        return view('Website.year', compact('year', 'songs', 'videos'))->with([
            'musics'    => $songs,
            'videosall' => $videos,
        ]);
    }

    public function privacyPolicy()
    {
        return view('Website.privacy-policy');
    }

    public function reportProblem()
    {
        return view('Website.report-problem');
    }

    public function step1()
    {
        return view('Website.step1');
    }

    public function step2()
    {
        return view('Website.step2');
    }

    public function step3()
    {
        return view('Website.step3');
    }

    public function streamAudio($filename)
    {
        $path = public_path('Dashboard_Assets/music/' . $filename);

        abort_unless(file_exists($path), 404);

        return response()->file($path, [
            'Content-Type' => 'audio/mpeg',
        ]);
    }

    public function videoAudio($filename)
    {
        $path = public_path('Dashboard_Assets/video/' . $filename);

        abort_unless(file_exists($path), 404);

        return response()->file($path, [
            'Content-Type' => 'video/mp4',
        ]);
    }

    public function get_music_comments($music_id)
    {
        $comments = Review::with('user')
            ->where('content_type', 'music')
            ->where('content_id', $music_id)
            ->latest()
            ->get();

        return response()->json($comments);
    }

    public function add_music_comment(Request $req)
    {
        $req->validate([
            'music_id' => ['required', 'integer'],
            'comment' => ['required', 'string', 'max:500'],
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),
            'content_type' => 'music',
            'content_id' => $req->music_id,
            'review_text' => $req->comment,
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'comment' => $review,
        ]);
    }

    public function add_video_comment(Request $req)
    {
        $req->validate([
            'video_id' => ['required', 'integer'],
            'comment' => ['required', 'string', 'max:500'],
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),
            'content_type' => 'video',
            'content_id' => $req->video_id,
            'review_text' => $req->comment,
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'comment' => $review,
        ]);
    }

    public function video_comments($video_id)
    {
        $comments = Review::with('user')
            ->where('content_type', 'video')
            ->where('content_id', $video_id)
            ->latest()
            ->get();

        return response()->json($comments);
    }

    public function update_comment(Request $req)
    {
        $req->validate([
            'review_id' => ['required', 'integer'],
            'comment'   => ['required', 'string', 'max:500'],
        ]);

        $review = Review::where('review_id', $req->review_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found or you are not authorized to edit it.',
            ], 403);
        }

        $review->update([
            'review_text' => $req->comment,
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'comment' => $review,
        ]);
    }

    public function get_music_rating($music_id)
    {
        $rating = Rating::where('user_id', Auth::id())
            ->where('content_type', 'music')
            ->where('content_id', $music_id)
            ->first();

        $average = Rating::where('content_type', 'music')
            ->where('content_id', $music_id)
            ->avg('rating_value');

        $total = Rating::where('content_type', 'music')
            ->where('content_id', $music_id)
            ->count();

        return response()->json([
            'user_rating' => $rating ? $rating->rating_value : 0,
            'average' => round($average ?? 0, 1),
            'total' => $total,
        ]);
    }

    public function save_music_rating(Request $req)
    {
        $req->validate([
            'music_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $rating = Rating::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'content_type' => 'music',
                'content_id' => $req->music_id,
            ],
            [
                'rating_value' => $req->rating,
            ]
        );

        return response()->json([
            'success' => true,
            'rating' => $rating->rating_value,
        ]);
    }

    public function get_video_rating($video_id)
    {
        $rating = Rating::where('user_id', Auth::id())
            ->where('content_type', 'video')
            ->where('content_id', $video_id)
            ->first();

        $average = Rating::where('content_type', 'video')
            ->where('content_id', $video_id)
            ->avg('rating_value');

        $total = Rating::where('content_type', 'video')
            ->where('content_id', $video_id)
            ->count();

        return response()->json([
            'user_rating' => $rating ? $rating->rating_value : 0,
            'average' => round($average ?? 0, 1),
            'total' => $total,
        ]);
    }

    public function save_video_rating(Request $req)
    {
        $req->validate([
            'video_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $rating = Rating::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'content_type' => 'video',
                'content_id' => $req->video_id,
            ],
            [
                'rating_value' => $req->rating,
            ]
        );

        return response()->json([
            'success' => true,
            'rating' => $rating->rating_value,
        ]);
    }

    public function submitReportProblem(Request $req)
    {
        $req->validate([
            'problem_type' => 'required|string',
            'name'         => 'required|string|max:255',
            'email'        => 'required|email',
            'description'  => 'required|string|max:2000',
            'screenshot'   => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $screenshotPath = null;

        if ($req->hasFile('screenshot')) {
            $screenshotPath = $req->file('screenshot')->store('problem_reports', 'public');
        }

        $data = [
            'problem_type'    => $req->problem_type,
            'name'            => $req->name,
            'email'           => $req->email,
            'description'     => $req->description,
            'screenshot_path' => $screenshotPath,
        ];

        Mail::to('ak3952009@gmail.com')->send(new ProblemReportMail($data));

        return back()->with('success', 'Your report has been submitted successfully! We will get back to you soon.');
    }

    public function filter()
    {
        $searchbar = trim(request('filter'));

        $artists = DB::table('artist')
            ->where('artist_name', 'LIKE', '%' . $searchbar . '%')
            ->select('artist_id', 'artist_name', 'artist_image')
            ->get();

        $artistIds = $artists->pluck('artist_id');

        $albums = DB::table('album as al')
            ->join('artist as a', 'a.artist_id', '=', 'al.artist_id')
            ->where(function ($q) use ($searchbar, $artistIds) {
                $q->where('al.album_name', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('al.release_year', 'LIKE', '%' . $searchbar . '%')
                    ->orWhereIn('al.artist_id', $artistIds);
            })
            ->select('al.album_id', 'al.album_name', 'al.cover_image', 'al.release_year', 'a.artist_name')
            ->distinct()
            ->get();
        $songs = DB::table('music as s')
            ->join('album as al', 'al.album_id', '=', 's.album_id')
            ->join('artist as a', 'a.artist_id', '=', 'al.artist_id')
            ->leftJoin('years as y', 'y.year_id', '=', 's.year_id')
            ->leftJoin('genres as g', 'g.genre_id', '=', 's.genre_id')
            ->leftJoin('language as l', 'l.language_id', '=', 's.language_id')
            ->where(function ($q) use ($searchbar, $artistIds) {
                $q->where('s.title', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('al.album_name', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('y.year_value', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('g.genre_name', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('l.language_name', 'LIKE', '%' . $searchbar . '%')
                    ->orWhereIn('a.artist_id', $artistIds);
            })
            ->select(
                's.music_id',
                's.title as song_title',
                's.thumbnail',
                's.music_file',
                'a.artist_id',
                'a.artist_name',
                'a.artist_image',
                'a.biography',
                'al.album_name',
                'y.year_value',
                'g.genre_name',
                'l.language_name'
            )
            ->distinct()
            ->get();

        $videos = DB::table('video as v')
            ->join('album as al', 'al.album_id', '=', 'v.album_id')
            ->join('artist as a', 'a.artist_id', '=', 'al.artist_id')
            ->leftJoin('years as y', 'y.year_id', '=', 'v.year_id')
            ->leftJoin('genres as g', 'g.genre_id', '=', 'v.genre_id')
            ->leftJoin('language as l', 'l.language_id', '=', 'v.language_id')
            ->where(function ($q) use ($searchbar, $artistIds) {
                $q->where('v.title', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('al.album_name', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('y.year_value', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('g.genre_name', 'LIKE', '%' . $searchbar . '%')
                    ->orWhere('l.language_name', 'LIKE', '%' . $searchbar . '%')
                    ->orWhereIn('a.artist_id', $artistIds);
            })
            ->select(
                'v.video_id',
                'v.title as video_title',
                'v.thumnail_video',
                'v.video_file',
                'a.artist_id',
                'a.artist_name',
                'a.artist_image',
                'a.biography',
                'al.album_name',
                'y.year_value',
                'g.genre_name',
                'l.language_name'
            )
            ->distinct()
            ->get();
        $musics = Music::with('artist')->get();
        $videosall = Video::with('artist')->get();
        return view('Website.search', compact(
            'artists',
            'albums',
            'songs',
            'videos',
            'musics',
            'videosall'
        ));
    }


    // public function filter()
    // {
    //     $searchbar = trim(request('filter'));

    //     // =====================================================
    //     // 1. FIND MATCHING ARTISTS
    //     // =====================================================

    //     $artists = DB::select("
    //         SELECT
    //             a.artist_id,
    //             a.artist_name,
    //             a.artist_image
    //         FROM artist a
    //         WHERE a.artist_name LIKE CONCAT('%', :search, '%')
    //     ", [
    //         'search' => $searchbar
    //     ]);


    //     // =====================================================
    //     // 2. FIND MATCHING ALBUMS
    //     // =====================================================

    //     $albums = DB::select("
    //         SELECT
    //             al.album_id,
    //             al.album_name,
    //             al.cover_image,
    //             a.artist_id,
    //             a.artist_name,
    //             a.artist_image
    //         FROM album al
    //         JOIN artist a
    //             ON a.artist_id = al.artist_id
    //         WHERE al.album_name LIKE CONCAT('%', :search, '%')
    //     ", [
    //         'search' => $searchbar
    //     ]);


    //     // =====================================================
    //     // 3. FIND MATCHING SONGS
    //     // =====================================================

    //     $songs = DB::select("
    //         SELECT
    //             s.music_id,
    //             s.title AS song_title,
    //             s.music_file,
    //             s.thumbnail,

    //             al.album_id,
    //             al.album_name,

    //             a.artist_id,
    //             a.artist_name,
    //             a.artist_image

    //         FROM music s

    //         JOIN album al
    //             ON al.album_id = s.album_id

    //         JOIN artist a
    //             ON a.artist_id = al.artist_id

    //         WHERE s.title LIKE CONCAT('%', :search, '%')
    //     ", [
    //         'search' => $searchbar
    //     ]);


    //     // =====================================================
    //     // 4. FIND MATCHING VIDEOS
    //     // =====================================================

    //     $videos = DB::select("
    //         SELECT
    //             v.video_id,
    //             v.title AS video_title,
    //             v.video_file,
    //             v.thumnail_video,

    //             al.album_id,
    //             al.album_name,

    //             a.artist_id,
    //             a.artist_name,
    //             a.artist_image

    //         FROM video v

    //         JOIN album al
    //             ON al.album_id = v.album_id

    //         JOIN artist a
    //             ON a.artist_id = al.artist_id

    //         WHERE v.title LIKE CONCAT('%', :search, '%')
    //     ", [
    //         'search' => $searchbar
    //     ]);


    //     // =====================================================
    //     // NOW GET RELATED CONTENT
    //     // =====================================================

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Artist search mila
    //     |--------------------------------------------------------------------------
    //     |
    //     | Agar artist match hua hai to us artist ke:
    //     | Albums
    //     | Songs
    //     | Videos
    //     |
    //     | bhi show honge.
    //     |
    //     */

    //     if (count($artists) > 0) {

    //         $artistIds = array_column($artists, 'artist_id');

    //         $placeholders = implode(',', array_fill(0, count($artistIds), '?'));


    //         // Artist ke albums
    //         $relatedAlbums = DB::select("
    //             SELECT
    //                 al.album_id,
    //                 al.album_name,
    //                 al.cover_image,
    //                 a.artist_id,
    //                 a.artist_name
    //             FROM album al
    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id
    //             WHERE a.artist_id IN ($placeholders)
    //         ", $artistIds);


    //         // Artist ke songs
    //         $relatedSongs = DB::select("
    //             SELECT
    //                 s.music_id,
    //                 s.title AS song_title,
    //                 s.music_file,
    //                 s.thumbnail,

    //                 al.album_id,
    //                 al.album_name,

    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM music s

    //             JOIN album al
    //                 ON al.album_id = s.album_id

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE a.artist_id IN ($placeholders)
    //         ", $artistIds);


    //         // Artist ke videos
    //         $relatedVideos = DB::select("
    //             SELECT
    //                 v.video_id,
    //                 v.title AS video_title,
    //                 v.video_file,
    //                 v.thumnail_video,

    //                 al.album_id,
    //                 al.album_name,

    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM video v

    //             JOIN album al
    //                 ON al.album_id = v.album_id

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE a.artist_id IN ($placeholders)
    //         ", $artistIds);


    //         $albums = collect($albums)
    //             ->merge($relatedAlbums)
    //             ->unique('album_id')
    //             ->values()
    //             ->all();


    //         $songs = collect($songs)
    //             ->merge($relatedSongs)
    //             ->unique('music_id')
    //             ->values()
    //             ->all();


    //         $videos = collect($videos)
    //             ->merge($relatedVideos)
    //             ->unique('video_id')
    //             ->values()
    //             ->all();
    //     }


    //     // =====================================================
    //     // ALBUM MATCH HUA
    //     // =====================================================

    //     if (count($albums) > 0) {

    //         $albumIds = array_column($albums, 'album_id');

    //         $placeholders = implode(',', array_fill(0, count($albumIds), '?'));


    //         // Album ke songs
    //         $relatedSongs = DB::select("
    //             SELECT
    //                 s.music_id,
    //                 s.title AS song_title,
    //                 s.music_file,
    //                 s.thumbnail,

    //                 al.album_id,
    //                 al.album_name,

    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM music s

    //             JOIN album al
    //                 ON al.album_id = s.album_id

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE al.album_id IN ($placeholders)
    //         ", $albumIds);


    //         // Album ke videos
    //         $relatedVideos = DB::select("
    //             SELECT
    //                 v.video_id,
    //                 v.title AS video_title,
    //                 v.video_file,
    //                 v.thumnail_video,

    //                 al.album_id,
    //                 al.album_name,

    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM video v

    //             JOIN album al
    //                 ON al.album_id = v.album_id

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE al.album_id IN ($placeholders)
    //         ", $albumIds);


    //         $songs = collect($songs)
    //             ->merge($relatedSongs)
    //             ->unique('music_id')
    //             ->values()
    //             ->all();


    //         $videos = collect($videos)
    //             ->merge($relatedVideos)
    //             ->unique('video_id')
    //             ->values()
    //             ->all();
    //     }


    //     // =====================================================
    //     // SONG MATCH HUA
    //     // =====================================================

    //     if (count($songs) > 0) {

    //         $albumIds = array_column($songs, 'album_id');

    //         $albumIds = array_unique($albumIds);

    //         $placeholders = implode(',', array_fill(0, count($albumIds), '?'));


    //         // Song ke album
    //         $relatedAlbums = DB::select("
    //             SELECT
    //                 al.album_id,
    //                 al.album_name,
    //                 al.cover_image,
    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM album al

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE al.album_id IN ($placeholders)
    //         ", $albumIds);


    //         // Same album ke videos
    //         $relatedVideos = DB::select("
    //             SELECT
    //                 v.video_id,
    //                 v.title AS video_title,
    //                 v.video_file,
    //                 v.thumnail_video,

    //                 al.album_id,
    //                 al.album_name,

    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM video v

    //             JOIN album al
    //                 ON al.album_id = v.album_id

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE al.album_id IN ($placeholders)
    //         ", $albumIds);


    //         $albums = collect($albums)
    //             ->merge($relatedAlbums)
    //             ->unique('album_id')
    //             ->values()
    //             ->all();


    //         $videos = collect($videos)
    //             ->merge($relatedVideos)
    //             ->unique('video_id')
    //             ->values()
    //             ->all();
    //     }


    //     // =====================================================
    //     // VIDEO MATCH HUA
    //     // =====================================================

    //     if (count($videos) > 0) {

    //         $albumIds = array_column($videos, 'album_id');

    //         $albumIds = array_unique($albumIds);

    //         $placeholders = implode(',', array_fill(0, count($albumIds), '?'));


    //         // Video ka album
    //         $relatedAlbums = DB::select("
    //             SELECT
    //                 al.album_id,
    //                 al.album_name,
    //                 al.cover_image,
    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM album al

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE al.album_id IN ($placeholders)
    //         ", $albumIds);


    //         // Same album ke songs
    //         $relatedSongs = DB::select("
    //             SELECT
    //                 s.music_id,
    //                 s.title AS song_title,
    //                 s.music_file,
    //                 s.thumbnail,

    //                 al.album_id,
    //                 al.album_name,

    //                 a.artist_id,
    //                 a.artist_name,
    //                 a.artist_image

    //             FROM music s

    //             JOIN album al
    //                 ON al.album_id = s.album_id

    //             JOIN artist a
    //                 ON a.artist_id = al.artist_id

    //             WHERE al.album_id IN ($placeholders)
    //         ", $albumIds);


    //         $albums = collect($albums)
    //             ->merge($relatedAlbums)
    //             ->unique('album_id')
    //             ->values()
    //             ->all();


    //         $songs = collect($songs)
    //             ->merge($relatedSongs)
    //             ->unique('music_id')
    //             ->values()
    //             ->all();
    //     }


    //     // =====================================================
    //     // SEND DATA TO SEARCH PAGE
    //     // =====================================================

    //     return view('Website.search', [
    //         'artists' => $artists,
    //         'albums' => $albums,
    //         'songs' => $songs,
    //         'videos' => $videos,
    //     ]);
    // }

}
