<div class="profile-sidebar">
    <div class="user-widget">
        <div class="pro-avatar">{{ Str::upper(Str::substr(Auth::user()->name, 0, 2)) }}</div>
        <div class="rating">
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star"></i>
        </div>
        <div class="user-info-cont">
            <h4 class="usr-name">
                @if (isset(Auth::user()->menteeProfile->first_name))
                    {{ Auth::user()->menteeProfile->first_name }} {{ Auth::user()->menteeProfile->last_name }}
                @else
                    Full Names
                @endif
            </h4>
            @if (isset(Auth::user()->menteeProfile->first_name))
                {{ Auth::user()->menteeProfile->specialization }}
            @else
                Career Specialization
            @endif
        </div>
    </div>
    <div class="progress-bar-custom">
        <h6>Complete your profiles ></h6>
        <div class="pro-progress">
            <div class="tooltip-toggle" tabindex="0"></div>
            <div class="tooltip">80%</div>
        </div>
    </div>
    <div class="custom-sidebar-nav">
        <ul>
            <li><a href="/dashboard" class="active"><i class="fas fa-home"></i>Dashboard <span><i
                            class="fas fa-chevron-right"></i></span></a></li>

            <li><a href="/applications"><i class="fas fa-clock"></i>Job applications <span><i
                class="fas fa-chevron-right"></i></span></a></li>
            @if (!isset(Auth::user()->candidate))
                
            <li><a href="/checkout-mentorship"><i class="fas fa-clock"></i>Join our program <span><i
                class="fas fa-chevron-right"></i></span></a></li>
            @endif
            <li><a href="#"><i class="fas fa-clock"></i>Bookings <span><i
                            class="fas fa-chevron-right"></i></span></a></li>
            <li><a href="/schedules"><i class="fas fa-hourglass-start"></i>Schedule
                    Timings <span><i class="fas fa-chevron-right"></i></span></a></li>
            <li><a href="#"><i class="fas fa-comments"></i>Messages <span><i
                            class="fas fa-chevron-right"></i></span></a></li>
            <li><a href="#"><i class="fab fa-blogger-b"></i>More <span><i
                            class="fas fa-chevron-right"></i></span></a></li>
            <li><a href="/profile"><i class="fas fa-user-cog"></i>Profile <span><i
                            class="fas fa-chevron-right"></i></span></a></li>
            <li><a href="{{ route('logout') }}" onclick="event.preventDefault();
                document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i>Logout <span><i
                            class="fas fa-chevron-right"></i></span></a></li>

        </ul>
    </div>
</div>
