<div class="profile-sidebar">
    <!-- <div class="user-widget">
        <div class="rating">
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star filled"></i>
            <i class="fas fa-star"></i>
        </div>
      
    </div>
    <div class="progress-bar-custom">
        <h6>Complete your profiles ></h6>
        <div class="pro-progress">
            <div class="tooltip-toggle" tabindex="0"></div>
            <div class="tooltip">80%</div>
        </div>
    </div> -->
    <div class="custom-sidebar-nav">
        <ul>
            <li>
                <a href="/dashboard" class="active">
                    <i class="fas fa-home"></i>Dashboard <span><i class="fas fa-chevron-right"></i></span>
                </a>
            </li>
            <li>
                <a href="/blogs"><i class="fas fa-clock"></i>Blog <span><i class="fas fa-chevron-right"></i></span></a>
            </li>

            <li>
                <a href="/services"><i class="fas fa-eye"></i>Services <span><i class="fas fa-chevron-right"></i></span>
                </a>
            </li>
            <li>
                <a href="/works"><i class="fab fa-blogger-b"></i>Works <span><i class="fas fa-chevron-right"></i></span>
                </a>
            </li>
            <li>
                <a href="/profile/{{ Auth::user()->id }}"><i class="fas fa-user-cog"></i>Profile <span><i class="fas fa-chevron-right"></i></span>
                </a>
            </li>
            <li>
                <a href="/users"><i class="fas fa-hourglass-start"></i>Users<span><i class="fas fa-chevron-right"></i></span>
                </a>
            </li>
            <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault();
                document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i>Logout <span><i class="fas fa-chevron-right"></i></span>
                </a>
            </li>

        </ul>
    </div>
</div>