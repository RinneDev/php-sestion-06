<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('page_title').paadars</title>
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('Font-awesomepro7-3-1/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset("https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css")}}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">

</head>
<body class="secendry">

<div class="container align-items-center d-flex justify-content-center ">

          <div class="w-75 mt-6">
              <nav class="custom-navbar " dir="rtl">

                  <div class="nav-overflow g-2 " data-bs-toggle="nav-overflow">
                      <ul class="nav nav-pills align-items-center flex-nowrap   theme-reset">

                          <li class="nav-item">
                              <a href="{{route('home')}}">
                                  <img src="{{ asset('img/Pic1-min.png') }}" width="48" alt="logo">
                              </a>
                          </li>

                          <li class="nav-item">
                              <a class="nav-link" href="{{route('home')}}">خانه</a>
                          </li>

                          <li class="nav-item position-relative">
                              <button class="nav-link" type="button" data-bs-toggle="menu">
                                  ابتدایی
                              </button>
                              <div class="menu">
                                  <a class="menu-item" href="#">کلاس اول</a>
                                  <a class="menu-item" href="#">کلاس دوم</a>
                                  <a class="menu-item" href="#">کلاس سوم</a>
                                  <a class="menu-item" href="#">کلاس چهارم</a>
                                  <a class="menu-item" href="#">کلاس پنجم</a>
                                  <a class="menu-item" href="#">کلاس ششم</a>
                              </div>
                          </li>

                          <li class="nav-item position-relative">
                              <button class="nav-link" type="button" data-bs-toggle="menu">
                                  متوسطه اول
                              </button>
                              <div class="menu">
                                  <a class="menu-item" href="#">کلاس هفتم</a>
                                  <a class="menu-item" href="#">کلاس هشتم</a>
                                  <a class="menu-item" href="#">کلاس نهم</a>
                              </div>
                          </li>

                          <li class="nav-item position-relative">
                              <button class="nav-link" type="button" data-bs-toggle="menu">
                                  متوسطه دوم
                              </button>
                              <div class="menu">
                                  <a class="menu-item" href="{{route('tenth')}}">کلاس دهم</a>
                                  <a class="menu-item" href="{{route('eleventh')}}">کلاس یازدهم</a>
                                  <a class="menu-item" href="#">کلاس دوازدهم</a>
                              </div>
                          </li>

                          <li class="nav-item">
                              <a class="nav-link" href="{{route('upload')}}">ارسال محتوا</a>
                          </li>

                          <li class="nav-item">
                              <a class="nav-link" href="#">درباره ما</a>
                          </li>

                          <li class="nav-item">
                              <a class="nav-link" href="#">تماس با ما</a>
                          </li>

                          <li class="nav-item">
                              <a class="nav-link" href="#">آموزش یاران</a>
                          </li>

                          <li class="nav-item ms-auto">
                              <a href="#" class="download-btn d-flex align-items-center gap-2 text-decoration-none fg-white">
                                  دانلود اپلیکیشن
                              </a>
                          </li>
                      </ul>
                  </div>


              </nav>
          </div>

</div>

@yield('body-home')

@yield('upload')

@yield('tenth-books')

<footer class=" py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-12 md:col-6 lg:col-4">
                <h4 class="fg-warning mb-3">Lorem</h4>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                    Doloribus ex, facere inventore ipsa libero praesentium.
                </p>
            </div>

            <div class="col-12 md:col-6 lg:col-4">
                <h5 class="fg-warning mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="fg-black text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="#" class="fg-black text-decoration-none">About</a></li>
                    <li class="mb-2"><a href="#" class="fg-black text-decoration-none">Services</a></li>
                    <li class="mb-2"><a href="#" class="fg-black text-decoration-none">Portfolio</a></li>
                    <li class="mb-2"><a href="#" class="fg-black text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <div class="col-12 md:col-6 lg:col-4">
                <h5 class="fg-warning mb-3">Follow Us</h5>

                <div class="d-flex fg-black">
                    <a href="#" class="fg-black">
                        <i class="fa-brands fa-2x fa-facebook"></i>
                    </a>

                    <a href="#" class="fg-black">
                        <i class="fa-brands fa-2x fa-youtube"></i>
                    </a>

                    <a href="#" class="fg-black">
                        <i class="fa-brands fa-2x fa-x-twitter"></i>
                    </a>

                    <a href="#" class="fg-black">
                        <i class="fa-brands fa-2x fa-instagram"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 md:col-6 lg:col-4">
                <h5 class="fg-warning mb-3">Contact Us</h5>

                <div class="d-flex align-items-start gap-2">
                    <i class="fa-solid fa-map-location-dot fg-warning fs-5"></i>
                    <p class=" mb-0 py-3">
                        Lorem ipsum dolor sit amet, consectetur radicalising elit.
                        Libero, quaerat?
                    </p>
                </div>
            </div>

        </div>

        <hr class=" my-4">

        <p class="text-center  mb-0 py-5">
            Copyright © 2026 All Rights Reserved.
        </p>

    </div>
</footer>

<script type="module"  src="{{asset('Bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src= "{{asset("https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js")}}" ></script>
<script src="{{asset('js/home.js')}}"></script>
</body>
</html>
