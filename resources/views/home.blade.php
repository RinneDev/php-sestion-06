@extends('master')
@section('page_title') home @endsection
@section('body-home')
    <section class=" my-12 container" dir="rtl">
        <div class="-fluid px-lg-5 py-4 " style="margin-top: 100px ">
            <div class="row align-items-start">

                <div class="col-12 lg:col-7">

                    <h2 class="fw-bold">
                        !    با ما دیگر نگران سوالات و امتحانات خود نباشید
                    </h2>

                    <hr class="hr-border"
                        style="width: 49%">

                    <p class="mt-4 fw-bold">
                        اگر به دنبال گام به گام، جزوه، نمونه سوال و یا محتوای آموزشی
                        دیگر هستید، بهترین جا پادرس است. هزاران محتوای مرتبط با درس
                        و پایه تحصیلی خود را به راحتی و رایگان استفاده کنید.
                    </p>

                    <a href="#" class="btn-solid theme-accent rounded-pill px-4 py-2 mt-3">
                        مشاهده مطالب
                    </a>

                </div>

                <div class="col-12 lg:col-5 px-12 me-auto">
                    <img src="{{ asset('img/img-for-home/Pic3-min.png') }}"
                         class="img-fluid w-100"
                         alt="Student">
                </div>


            </div>
        </div>

        <div class=" mb-12">
            <h2>پایه تحصیلی را انتخاب کنید </h2>
            <hr class="hr-border">
            <div class="row g-3">

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class="fg-accent fw-bold display-3">1</h2>
                            <h3>پایه اول</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class="fg-accent fw-bold display-3">2</h2>
                            <h3>پایه دوم</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class="fg-accent fw-bold display-3">3</h2>
                            <h3>پایه سوم</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class="fg-accent fw-bold display-3">4</h2>
                            <h3>پایه چهارم</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg-black link-none">
                           <h2 class="fg-accent fw-bold display-3">5</h2>
                            <h3>پایه پنجم</h3></a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class="fg-accent fw-bold display-3">6</h2>
                            <h3>پایه ششم</h3>
                        </a>
                    </div>
                </div>

                       {{--  after6--}}

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class="fw-bold display-3 middle1">7</h2>
                            <h3>پایه هفتم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class=" fw-bold display-3 middle1">8</h2>
                            <h3>پایه هشتم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg-black link-none">
                            <h2 class=" fw-bold display-3 middle1">9</h2>
                            <h3>پایه نهم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="{{ route('tenth') }}" class="fg-black link-none">
                            <h2 class="fw-bold display-3 middle2">10</h2>
                            <h3>پایه دهم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="{{route('eleventh')}}" class="fg-black link-none">
                            <h2 class="fg-accent fw-bold display-3 middle2">11</h2>
                            <h3>پایه یازدهم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg-black link-none">
                            <h2 class="fg-accent fw-bold display-3">12</h2>
                            <h3>پایه دوازدهم </h3>
                        </a>
                    </div>
                </div>


                    {{--بعد کلاس ها --}}
                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic8.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+1,800</h5>
                        <h5>سوالات متنی</h5>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic7.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+ 9,000</h5>
                        <h5>ویدئو</h5>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic6.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+ 7,000</h5>
                        <h5>نمونه سوالات </h5>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic5.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+ 6,000 </h5>
                        <h5>جزوات</h5>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic8.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+1,800</h5>
                        <h5>سوالات متنی</h5>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic4.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+ 11,000 </h5>
                        <h5>گام به گام</h5>
                    </div>
                </div>


            </div>
        </div>

        <section class="row m-auto">

            <div class="col-12 md:col-6 text-center mt-12">
                <img
                    src="{{ asset('img/img-for-home/Pic9-min37 (1).png') }}"
                    alt="application-paadrse"
                    class="img-fluid"
                    style="max-width: 400px;"
                >
            </div>

            <div class="col-12 md:col-6 mt-12">

                <h2 class="fw-bold">
                    دانلود اپلیکیشن پادرس
                </h2>

                <hr class="hr-border" style="width: 20%">

                <p>Lorem ipsum dolor sit amet, consect
                    etur adipisicing elit. Adipisci aspernatur atque consectetur
                    delectus dignissimos excepturi illo laudanti
                    optio reprehenderit tempore!</p>

            </div>

        </section>

        <section class="latest-section mt-5 py-4" dir="rtl">

            <!-- عنوان سکشن -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h2 class="fw-bold mb-2">آخرین مطالب</h2>
                    <hr class="hr-border" style="width: 50%">
                </div>

                <a href="#" class="latest-all-link">
                    مشاهده همه
                    <i class="fa-solid fa-arrow-left me-2"></i>
                </a>

            </div>

            <!-- اسلایدر -->
            <div class="swiper latest-swiper">

                <div class="swiper-wrapper">

                    <!-- کارت اول -->
                    <div class="swiper-slide">

                        <a href="#" class="latest-card">

                            <div class="latest-cover latest-purple">
                                <i class="fa-solid fa-book-open"></i>
                                <span>گام به گام</span>
                            </div>

                            <div class="latest-content">

                        <span class="latest-category purple-category">
                            گام به گام
                        </span>

                                <h5>فصل چهارم ریاضی پنجم</h5>

                                <p>
                                    مطالب آموزشی و پاسخ تمرین‌های فصل چهارم
                                </p>

                                <div class="latest-card-footer">
                                    <span>مشاهده مطلب</span>
                                    <i class="fa-solid fa-arrow-left"></i>
                                </div>

                            </div>

                        </a>

                    </div>

                    <!-- کارت دوم -->
                    <div class="swiper-slide">

                        <a href="#" class="latest-card">

                            <div class="latest-cover latest-green">
                                <i class="fa-solid fa-file-lines"></i>
                                <span>جزوه درسی</span>
                            </div>

                            <div class="latest-content">

                        <span class="latest-category green-category">
                            جزوه درسی
                        </span>

                                <h5>فصل ۶ علوم هشتم</h5>

                                <p>
                                    جزوه کامل درس علوم برای مطالعه و یادگیری
                                </p>

                                <div class="latest-card-footer">
                                    <span>مشاهده مطلب</span>
                                    <i class="fa-solid fa-arrow-left"></i>
                                </div>

                            </div>

                        </a>

                    </div>

                    <!-- کارت سوم -->
                    <div class="swiper-slide">

                        <a href="#" class="latest-card">

                            <div class="latest-cover latest-orange">
                                <i class="fa-solid fa-clipboard-question"></i>
                                <span>نمونه سوال</span>
                            </div>

                            <div class="latest-content">

                        <span class="latest-category orange-category">
                            نمونه سوالات
                        </span>

                                <h5>درس ۱ منطق دهم</h5>

                                <p>
                                    نمونه سوال برای آمادگی امتحان
                                </p>

                                <div class="latest-card-footer">
                                    <span>مشاهده مطلب</span>
                                    <i class="fa-solid fa-arrow-left"></i>
                                </div>

                            </div>

                        </a>

                    </div>

                    <!-- کارت چهارم -->
                    <div class="swiper-slide">

                        <a href="#" class="latest-card">

                            <div class="latest-cover latest-blue">
                                <i class="fa-solid fa-circle-play"></i>
                                <span>ویدئو آموزشی</span>
                            </div>

                            <div class="latest-content">

                        <span class="latest-category blue-category">
                            ویدئو آموزشی
                        </span>

                                <h5>فصل ۲ فیزیک دوازدهم</h5>

                                <p>
                                    آموزش مباحث فصل دوم فیزیک
                                </p>

                                <div class="latest-card-footer">
                                    <span>مشاهده مطلب</span>
                                    <i class="fa-solid fa-arrow-left"></i>
                                </div>

                            </div>

                        </a>

                    </div>

                </div>

                <!-- Pagination -->
                <div class="swiper-pagination latest-pagination"></div>

            </div>

            <!-- دکمه های اسلایدر -->
            <div class="latest-controls">

                <button type="button" class="latest-prev">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <button type="button" class="latest-next">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

            </div>

        </section>

    </section>


@endsection
