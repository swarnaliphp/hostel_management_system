@extends('layouts.app')

@section('content')
    

{{-- 

<section class="hero d-flex align-items-center text-white text-center">
  <div class="container">
    <h1 class="fw-bold">Find Your Perfect Hostel Room</h1>
    <p class="lead mt-3">Safe • Affordable • Comfortable Living</p>

    @guest
        
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg mt-4">
            Book Your Stay
        </a>
    @endguest

    @auth
        
        @if(Auth::user()->role === 'student')
            <a href="{{ route('student.rooms.index') }}" class="btn btn-primary btn-lg mt-4">
                Book Your Stay
            </a>
        @else
            
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg mt-4">
                Go to Dashboard
            </a>
        @endif
    @endauth

  </div>
</section>



<section id="rooms" class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Room Categories</h2>
      <p class="text-muted">Choose a room that fits your comfort</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2" class="card-img-top">
          <div class="card-body text-center">
            <h5>Single Room</h5>
            <p>Perfect for privacy & comfort</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="https://images.unsplash.com/photo-1586105251261-72a756497a11" class="card-img-top">
          <div class="card-body text-center">
            <h5>Double Sharing</h5>
            <p>Affordable & friendly stay</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow h-100">
          <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427" class="card-img-top">
          <div class="card-body text-center">
            <h5>Dormitory</h5>
            <p>Best for group living</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section id="facilities" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Facilities</h2>
    </div>

    <div class="row text-center g-4">
      <div class="col-md-3 icon-box">
        <i class="fas fa-wifi"></i>
        <h6 class="mt-2">Free WiFi</h6>
      </div>
      <div class="col-md-3 icon-box">
        <i class="fas fa-shield-alt"></i>
        <h6 class="mt-2">24x7 Security</h6>
      </div>
      <div class="col-md-3 icon-box">
        <i class="fas fa-utensils"></i>
        <h6 class="mt-2">Mess Facility</h6>
      </div>
      <div class="col-md-3 icon-box">
        <i class="fas fa-bed"></i>
        <h6 class="mt-2">Clean Rooms</h6>
      </div>
    </div>
  </div>
</section>


<section class="py-5 text-white text-center bg-primary">
  <div class="container">
    <h2>Ready to Book Your Room?</h2>
    <p class="mt-2">Create your account and reserve today</p>
    <a href="{{ route('register') }}" class="btn btn-light btn-lg mt-3">Get Started</a>
  </div>
</section>
@endsection --}}


<body>

  <!-- ***** Preloader Start ***** -->
  {{-- <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div> --}}
  <!-- ***** Preloader End ***** -->

  {{-- <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> info@company.com</li>
            <li><i class="fa fa-map"></i> Sunny Isles Beach, FL 33160</li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <ul class="social-links">
            <li><a href="#"><i class="fab fa-facebook"></i></a></li>
            <li><a href="https://x.com/minthu" target="_blank"><i class="fab fa-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div> --}}

 

  <div class="main-banner">
    <div class="owl-carousel owl-banner">
      <div class="item item-1">
        <div class="header-text">
          {{-- <span class="category">Toronto, <em>Canada</em></span> --}}
          <h2>Hurry!<br>Get the Best hostels for you</h2>
        </div>
      </div>
      <div class="item item-2">
        <div class="header-text">
          {{-- <span class="category">Melbourne, <em>Australia</em></span> --}}
          <h2>Be Quick!<br>Get the best hostel in town</h2>
        </div>
      </div>
      <div class="item item-3">
        <div class="header-text">
          {{-- <span class="category">Miami, <em>South Florida</em></span> --}}
          <h2>Affordable & Safe<br>Hostel Rooms for Students</h2>

        </div>
      </div>
    </div>
  </div>

  {{-- <div class="featured section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image">
            <img src="assets/images/featured.jpg" alt="">
            <a href="property-details.html"><img src="assets/images/featured-icon.png" alt="" style="max-width: 60px; padding: 0px;"></a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="section-heading">
            <h6>| Featured</h6>
            <h2>Best singleroom &amp; Sea view</h2>
          </div>
          <div class="accordion" id="accordionExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  Best useful links ?
                </button>
              </h2>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                Get <strong>the best doubleroom</strong> website template in HTML CSS and Bootstrap for your business. TemplateMo provides you the <a href="https://www.google.com/search?q=best+free+css+templates" target="_blank">best free CSS templates</a> in the world. Please tell your friends about it.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  How does this work ?
                </button>
              </h2>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Dolor <strong>almesit amet</strong>, consectetur adipiscing elit, sed doesn't eiusmod tempor incididunt ut labore consectetur <code>adipiscing</code> elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Why is doubleroom Agency the best ?
                </button>
              </h2>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Dolor <strong>almesit amet</strong>, consectetur adipiscing elit, sed doesn't eiusmod tempor incididunt ut labore consectetur <code>adipiscing</code> elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="info-table">
            <ul>
              <li>
                <img src="assets/images/info-icon-01.png" alt="" style="max-width: 52px;">
                <h4>250 m2<br><span>Total Flat Space</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-02.png" alt="" style="max-width: 52px;">
                <h4>Contract<br><span>Contract Ready</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-03.png" alt="" style="max-width: 52px;">
                <h4>Payment<br><span>Payment Process</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-04.png" alt="" style="max-width: 52px;">
                <h4>Safety<br><span>24/7 Under Control</span></h4>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div> --}}

  {{-- <div class="video section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Video View</h6>
            <h2>Get Closer View & Different Feeling</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="video-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="video-frame">
            <img src="assets/images/video-frame.jpg" alt="">
            <a href="https://youtube.com" target="_blank"><i class="fa fa-play"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div> --}}

  {{-- <div class="fun-facts">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="wrapper">
            <div class="row">
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="34" data-speed="1000"></h2>
                   <p class="count-text ">Buildings<br>Finished Now</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="12" data-speed="1000"></h2>
                  <p class="count-text ">Years<br>Experience</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="24" data-speed="1000"></h2>
                  <p class="count-text ">Awwards<br>Won 2023</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> --}}

  <div class="section best-deal">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="section-heading">
                    <h6>| Best Deal</h6>
                    <h2>Find Your Best Deal Right Now!</h2>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="tabs-content">
                    <div class="row">
                        <div class="nav-wrapper">
                            <ul class="nav nav-tabs" role="tablist">
                                @foreach($categories as $category)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                data-bs-toggle="tab"
                                                data-bs-target="#category{{ $category->id }}"
                                                type="button">
                                            {{ $category->name }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="tab-content">
    @foreach($categories as $category)
        @php
            $room = $category->featuredRoom; // get the single featured room
        @endphp

        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="category{{ $category->id }}">
            
            @if($room)
                <div class="row">
                    {{-- Room Details --}}
                    <div class="col-lg-3">
                        <div class="info-table">
                            <ul>
                                <li>Total Space: <span>{{ $room->total_space }} sq ft</span></li>
                                <li>Floor: <span>{{ $room->floor }}</span></li>
                                <li>Number of Rooms: <span>{{ $room->number_of_rooms }}</span></li>
                                <li>Room No: <span>{{ $room->room_no }}</span></li>
                                <li>Attached Bathroom: <span>{{ $room->attached_bathroom ? 'Yes' : 'No' }}</span></li>
                                <li>Price: <span>₹{{ number_format($room->price, 2) }}</span></li>
                            </ul>
                        </div>
                    </div>

                    {{-- Room Image --}}
                    <div class="col-lg-6 text-center">
                        @if($room->image && file_exists(storage_path('app/public/'.$room->image)))
                            <img src="{{ asset('storage/'.$room->image) }}" alt="{{ $room->name }}" class="img-fluid mt-3">
                        @else
                            <img src="{{ asset('assets/images/default-room.jpg') }}" alt="No Image" class="img-fluid mt-3">
                        @endif
                    </div>

                    {{-- Room Name & Description --}}
                    <div class="col-lg-3">
                        <h4>Room Name: {{ $room->name }}</h4>
                        <p>{{ $room->description }}</p>
                        <div class="icon-button mt-2">
                            <a href="{{ route('rooms.show', $room->id) }}">
                                <i class="fa fa-calendar"></i> Book Room
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-center mt-3 text-muted">No featured room selected for this category.</p>
            @endif

        </div>
    @endforeach
</div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


  <div class="properties section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 offset-lg-4">
                <div class="section-heading text-center">
                    <h6>| Rooms</h6>
                    <h2>We Provide The Best Property You Like</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($rooms as $room)
            <div class="col-lg-4 col-md-6">
                <div class="item">
                    <a href="{{ route('rooms.show', $room->id) }}">
                        @if($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}">
                        @else
                            <img src="{{ asset('assets/images/default-room.jpg') }}" alt="No Image">
                        @endif
                    </a>
                    <span class="category">{{ $room->category->name ?? 'Uncategorized' }}</span>
                    <h6>₹{{ $room->price }}</h6>
                    <h4><a href="{{ route('rooms.show', $room->id) }}">{{ $room->name }}</a></h4>
                    <ul>
                        <li>Bedrooms: <span>{{ $room->number_of_rooms }}</span></li>
                        <li>Bathrooms: <span>{{ $room->attached_bathroom ? 1 : 0 }}</span></li>
                        <li>Area: <span>{{ $room->total_space }} sq. ft.</span></li>
                        <li>Floor: <span>{{ $room->floor }}</span></li>
                        <li>Room No: <span>{{ $room->room_no }}</span></li>
                    </ul>
                    <div class="main-button">
                        <a href="{{ route('rooms.show', $room->id) }}">See details</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>


  <div class="contact section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Contact Us</h6>
            <h2>Get In Touch With Our Agents</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div id="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="item phone">
                <img src="assets/images/phone-icon.png" alt="" style="max-width: 52px;">
                <h6>010-020-0340<br><span>Phone Number</span></h6>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="item email">
                <img src="assets/images/email-icon.png" alt="" style="max-width: 52px;">
                <h6>info@doubleroom.co<br><span>Business Email</span></h6>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <form id="contact-form" action="" method="post">
            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="name">Full Name</label>
                  <input type="name" name="name" id="name" placeholder="Your Name..." autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Email Address</label>
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="subject">Subject</label>
                  <input type="subject" name="subject" id="subject" placeholder="Subject..." autocomplete="on" >
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="message">Message</label>
                  <textarea name="message" id="message" placeholder="Your Message"></textarea>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Send Message</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

@endsection