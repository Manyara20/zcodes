@extends('layouts.mentor-app')
@section('content')


<div class="content">
 <div class="container">
  <div class="row justify-content-center">
   <div class="col-xl-10">
    @if (session('success'))
    <div class="alert alert-success">
     {{ session('success') }}
    </div>
    @endif
    <div class="card">
     <div class="card-body">
      <div class="mentor-widget">
       <div class="user-info-left align-items-center">
        <div class="mentor-img d-flex flex-wrap justify-content-center">
         <div class="pro-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
         <div class="rating text-center">
          <i class="fas fa-star filled"></i>
          <i class="fas fa-star filled"></i>
          <i class="fas fa-star filled"></i>
          <i class="fas fa-star filled"></i>
          <i class="fas fa-star"></i>
         </div>

        </div>
        <div class="user-info-cont">
         <h4 class="usr-name">{{ Auth::user()->username }}</h4>
         <!-- <p class="mentor-type">{{ Auth::user()->business_industry }}</p> -->
         <div class="mentor-action">
          <p class="mentor-type social-title">Contacts</p>
          <a href="javascript:void(0)" class="btn-blue">
           <i class="fas fa-comments"></i>
          </a>
          <a href="#" class="btn-blue">
           <i class="fas fa-envelope"></i>
          </a>
          <a href="javascript:void(0)" class="btn-blue" data-bs-toggle="modal" data-bs-target="#voice_call">
           <i class="fas fa-phone-alt"></i>
          </a>
         </div>
        </div>
       </div>
      </div>
     </div>
    </div>

    <div class="card">
     <div class="card-body custom-border-card pb-0">

      <div class="widget about-widget custom-about mb-0">
       <h4 class="widget-title">About Me</h4>
       <hr />
       <p>I am a Blockchain developer</p>
      </div>
     </div>
    </div>

    <div class="card">
     <div class="card-body custom-border-card pb-0">
      <div class="widget education-widget mb-0">
       <h4 class="widget-title">Personal Details</h4>
       <hr />
       <div class="experience-box">
        <ul class="experience-list profile-custom-list">
         <li>
          <div class="experience-content">
           <div class="timeline-content">
            <span>Name</span>
            <div class="row-result">{{ $user->name }}</div>
           </div>
          </div>
         </li>
         <li>
          <div class="experience-content">
           <div class="timeline-content">
            <span>Email</span>
            <div class="row-result">{{ $user->email }}</div>
           </div>
          </div>
         </li>
         <li>
          <div class="experience-content">
           <div class="timeline-content">
            <span>Carrer</span>
            <div class="row-result">Blockchain Developer</div>
           </div>
          </div>
         </li>
        </ul>
       </div>
      </div>

     </div>
    </div>
   </div>
  </div>
 </div>
</div>


<script>
 function hideForm() {
  if ($("#about-form").hasClass('collapse') == true) {
   $("#about-form").removeClass("collapse");
   $("#about").addClass("collapse");
  } else {
   $("#about-form").addClass("collapse");
   $("#about").removeClass("collapse");
  }
 }
</script>

@endsection

<div class="modal fade call-modal" id="voice_call">
 <div class="modal-dialog modal-dialog-centered" role="document">
  <div class="modal-content">
   <div class="modal-body">

    <div class="call-box incoming-box">
     <div class="call-wrapper">
      <div class="call-inner">
       <div class="call-user">
        <img alt="User Image" src="{{ secure_asset('/img/user/user.jpg') }}" class="call-avatar">
        <h4>Jonathan Doe</h4>
        <span>Connecting...</span>
       </div>
       <div class="call-items">
        <a href="javascript:void(0);" class="btn call-item call-end" data-bs-dismiss="modal" aria-label="Close"><i class="material-icons">call_end</i></a>
        <a href="voice-call.html" class="btn call-item call-start"><i class="material-icons">call</i></a>
       </div>
      </div>
     </div>
    </div>

   </div>
  </div>
 </div>
</div>