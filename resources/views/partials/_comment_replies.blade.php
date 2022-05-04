 @foreach( $post->comments as $comment )
 <div class="d-flex mb-4 display-comment">
  <img src="{{ asset('img/user.jpg') }}" class="img-fluid rounded" style="width: 45px; height: 45px;">
  <div class="ps-3">
   <h6 class="h4">
    <a href="#">{{ $comment->username }}</a>
    <small style="COLOR:#d2e"><i>{{ $comment->created_at }}</i></small>
   </h6>
   <p class="body-text centered-text">{{ $comment->body }}</p>

   <a href="" id="reply"></a>
   <!-- <form method="post" action="{{ route('reply.add') }}">
    @csrf
    <div class="form-group">
     <input type="text" name="comment_body" class="form-control" />
     <input type="hidden" name="post_id" value="{{ $post_id }} " />
     <input type="hidden" name="comment_id" value="{{ $comment->id }} " />
    </div>
    <div class="form-group">
     <input type="submit" class="btn btn-warning" value="Reply" />
    </div>
   </form> -->
  </div>
 </div>
 @endforeach