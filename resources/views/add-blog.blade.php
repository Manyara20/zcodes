@extends('layouts.mentor-app')
@section('content')

<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
        @include('partials.mentor-sidebar')
      </div>
      <div class="col-md-7 col-lg-8 col-xl-9 custom-edit-service">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h3 class="pb-3">Add Blog</h3>
                <form action="/add-blog" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="service-fields mb-3">
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="form-group">
                          <label>Blog Title <span class="text-danger">*</span></label>
                          <input class="form-control" name="title" type="text" value="NFT Tokens Development">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="service-fields mb-3">
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="form-group">
                          <label>Short Description</label>
                          <input class="form-control" name="short_description" type="text" value="short description">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="service-fields mb-3">
                    <h4 class="heading-2">Blog Category</h4>
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="form-group">
                          <label>Category <span class="text-danger">*</span></label>
                          <select class="form-control  form-select" name="category">
                            <option value="1">Blockchain</option>
                            <option value="2">Custom</option>
                            <option value="3">Web</option>
                            <option value="4">Mobile</option>
                            <option value="5">Startup</option>

                          </select>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="service-fields mb-3">
                    <h4 class="heading-2">Blog Details</h4>
                    <div class="row">
                      <div class="col-lg-12">
                        <div class="form-group">
                          <label>Descriptions <span class="text-danger">*</span></label>
                          <textarea id="about" class="form-control service-desc" name="full_description">blog details</textarea>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="service-fields mb-3">
                    <h4 class="heading-2">Blog Image </h4>
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="service-upload">
                          <i class="fas fa-cloud-upload-alt"></i>
                          <span>Upload Blog Image</span>
                          <input type="file" name="image" id="images">
                        </div>

                      </div>
                    </div>
                  </div>

                  <div class="submit-section">
                    <button class="btn btn-primary submit-btn" type="submit" name="form_submit" value="submit">Submit</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


</div>


<script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="{{ secure_asset('assets/js/jquery-3.6.0.min.js') }}"></script>

<script src="{{ secure_asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ secure_asset('assets/plugins/select2/js/select2.min.js') }}"></script>

<script src="{{ secure_asset('assets/plugins/theia-sticky-sidebar/ResizeSensor.js') }}"></script>
<script src="{{ secure_asset('assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js') }}"></script>

<script src="{{ secure_asset('assets/js/script.js') }}"></script>
@endsection