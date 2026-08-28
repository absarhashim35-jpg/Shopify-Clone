<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('Website.signup');
    }

    public function signup_email_store(Request $req)
    {
        $req->validate([
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:' . User::class,
            ],
        ]);
        session([
            'signup.email' =>  $req->email,
        ]);

        return redirect()->route('signup.password');
    }

    public function signup_password()
    {
        return view('Website.step1');
    }

    public function signup_password_store(Request $req)
    {
        $req->validate([
            'password' => [
                'required',
                'min:8',
            ],
        ]);
        session([
            'signup.password' => $req->password,
        ]);

        return redirect()->route('signup.profile');
    }
    public function signup_profile()
    {
        return view('Website.step2');
    }

    public function signup_profile_store(Request $req)
    {
        $req->validate([
            'fullname' => [
                'required',
                'string',
                'max:255',
            ],

            'day' => [
                'required',
                'integer',
                'between:1,31',
            ],

            'month' => [
                'required',
                'between:1,12',
            ],

            'year' => [
                'required',
                'integer',
                'digits:4',
            ],

            'gender' => [
                'required',
                'string',
            ],
        ]);

        $dateOfBirth = sprintf(
            '%04d-%02d-%02d',
            $req->year,
            $req->month,
            $req->day
        );
        if (!checkdate(
            (int) $req->month,
            (int) $req->day,
            (int) $req->year
        )) {
            return back()
                ->withErrors([
                    'day' => 'Please enter a valid date of birth.',
                ])
                ->withInput();
        }

        session([
            'signup.fullname' => $req->fullname,
            'signup.date_of_birth' => $dateOfBirth,
            'signup.gender' => $req->gender,
        ]);

        return redirect()->route('signup.contact');
    }

    public function signup_contact()
    {
        return view('Website.step3');
    }

    public function signup_contact_store(Request $req)
    {
        $req->validate([
            'phone' => [
                'required',
                'string',
                'max:20',
            ],
            'address' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        session([
            'signup.phone' => $req->phone,
            'signup.address' => $req->address,
        ]);

       return redirect()->route('signup.terms');
    }

    public function signup_terms()
    {
        return view('Website.step4');
    }

    public function signup_register(Request $req)
    {
        $req->validate([
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'fullname' => session('signup.fullname'),
            'email' => session('signup.email'),
            'date_of_birth' => session('signup.date_of_birth'),
            'gender' => session('signup.gender'),
            'password' => Hash::make(session('signup.password')),
            'phone' => session('signup.phone'),
            'address' => session('signup.address'),
            'role' => 'user',
        ]);

        event(new Registered($user));

        Auth::login($user);

        $req->session()->forget('signup');

        $req->session()->regenerate();

        return redirect()->route('home');
    }

    public function website_logout(Request $req)
    {
        Auth::logout();

        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function website_login_store(Request $req)
    {
        $credentials = $req->validate([
            'email' => [
                'required',
                'email',
            ],
            'password' => [
                'required',
            ],
        ]);

        if (Auth::attempt($credentials)) {

            $req->session()->regenerate();

            return redirect()->route('home');
        }

        return back()
            ->withErrors([
                'email' => 'The email or password is incorrect.',
            ])
            ->withInput($req->only('email'));
    }

    public function profile_additional_update(Request $req)
    {
        $req->validate([
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        $user->update([
            'phone' => $req->phone,
            'address' => $req->address,
        ]);

        return back()->with(
            'success',
            'Additional information updated successfully.'
        );
    }
    public function profile_image_update(Request $req)
    {
        $req->validate([
            'profile_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ]);

        $user = Auth::user();


        if ($user->profile_image) {

            $oldImage = public_path($user->profile_image);

            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
        }

        $imageName = time() . '_' . $req->file('profile_image')->getClientOriginalName();

        $req->file('profile_image')->move(
            public_path('Dashboard_Asset/user_image'),
            $imageName
        );

        $user->update([
            'profile_image' => 'Dashboard_Asset/user_image/' . $imageName,
        ]);

        return back()->with(
            'success',
            'Profile image updated successfully.'
        );
    }

    public function profile_update(Request $req)
    {
        $req->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:50'],
        ]);

        $user = Auth::user();

        $user->update([
            'fullname' => $req->fullname,
            'email' => $req->email,
            'date_of_birth' => $req->date_of_birth,
            'gender' => $req->gender,
        ]);

        return back()->with(
            'success',
            'Profile updated successfully.'
        );
    }


    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
}
