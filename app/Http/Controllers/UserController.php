<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Models\Candidate;
use App\Models\CareerClub;
use App\Models\ClubEvent;
use App\Models\MentorProfile;
use App\Models\MyEvent;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the users
     *
     * @param  \App\Models\User  $model
     * @return \Illuminate\View\View
     */
    public function __construct__()
    {
        return $this->middleware('auth');
    }

    public function index()
    {
        if(Auth::user()->account_type == 'admin'){
            return redirect()->route('home');
        }elseif(Auth::user()->account_type == "mentor"){
            return redirect()->route('mentor.dashboard');
        }

        if (Auth::user()->menteeProfile->published == 0){
            return redirect()->route('profile.edit');
        }

        $candidate = Candidate::where('email', Auth::user()->email)->get();
        $member = CareerClub::where('email', Auth::user()->email)->get();
        if(count($candidate) < 1 && count($member) < 1){
            return redirect()->route('join.club');
        }
        $mentors = MentorProfile::where('published', 1)->latest()->get();
        return view('mentees.dashboard-mentee', compact("mentors"));
    }

    public function editProfile()
    {
        if(Auth::user()->account_type == 'admin'){
            return redirect()->route('home');
        }
        return view('profile.user-edit');
    }

    public function myClub()
    {
        if(Auth::user()->account_type == 'admin'){
            return redirect()->route('home');
        }
        $club_events = ClubEvent::latest()->get();
        return view('user.my-club', compact('club_events'));
    }

    public function registerEvent($event_id)
    {
        if(Auth::user()->account_type == 'admin'){
            return redirect()->route('home');
        }
        $event = MyEvent::where('user_id', Auth::user()->id)->where('club_event_id', $event_id)->get();
        if($event->count() > 0){
            return back()->with("success", 'You are already registered');
        }
        MyEvent::create([
            'user_id' => Auth::user()->id,
            'club_event_id' => $event_id
        ]);
        return back()->with("success", 'You are now registered to this event');
    }
}
