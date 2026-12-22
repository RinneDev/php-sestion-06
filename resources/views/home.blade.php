@extends('master')
@section('page_title')home@endsection
@section('body-home')
    <section class="pe-12 my-12">
        <div class="container-fluid px-lg-5 py-4 " style="margin-top: 100px ">
            <div class="row align-items-start">

                <div class="col-12 lg:col-5 px-12 me-auto">
                    <img src="{{ asset('img/Pic3-min.png') }}"
                         class="img-fluid w-100"
                         alt="Student">
                </div>

                <div class="col-12 lg:col-7 text-end">

                    <h1 class="fw-bold">
                        !    با ما دیگر نگران سوالات و امتحانات خود نباشید
                    </h1>

                    <hr style="
                width: 55%;
                border: 0;
                border-top: 3px solid #7049f5;
                margin-right: 0;
                margin-left: auto;
                opacity: 1;
            ">

                    <p class="mt-4 fw-bold">
                        اگر به دنبال گام به گام، جزوه، نمونه سوال و یا محتوای آموزشی
                        دیگر هستید، بهترین جا پادرس است. هزاران محتوای مرتبط با درس
                        و پایه تحصیلی خود را به راحتی و رایگان استفاده کنید.
                    </p>

                    <a href="#" class="btn-solid theme-accent rounded-pill px-4 py-2 mt-3">
                        مشاهده مطالب
                    </a>

                </div>

            </div>
        </div>


        <div class="text-end ">
            <h2>پایه تحصیلی را انتخاب کنید </h2>
            <hr class="hr-border">
            <div class="row g-3">

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="#" class="fg text-decoration-none">
                            <h2 class="fg-accent fw-bold display-3">6</h2>
                            <h3>پایه ششم</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                           <h2 class="fg-accent fw-bold display-3">5</h2>
                            <h3>پایه پنجم</h3></a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class="fg-accent fw-bold display-3">4</h2>
                            <h3>پایه چهارم</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class="fg-accent fw-bold display-3">3</h2>
                            <h3>پایه سوم</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class="fg-accent fw-bold display-3">2</h2>
                            <h3>پایه دوم</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class="fg-accent fw-bold display-3">1</h2>
                            <h3>پایه اول</h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class="fg-accent fw-bold display-3">12</h2>
                            <h3>پایه دوازدهم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class="fg-accent fw-bold display-3 middle2">11</h2>
                            <h3>پایه یازدهم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                        <a href="{{ route('tenth') }}">
                            <h2 class="fw-bold display-3 middle2">10</h2>
                            <h3>پایه دهم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                      <a href="#" class="fg text-decoration-none">
                           <h2 class=" fw-bold display-3 middle1">9</h2>
                           <h3>پایه نهم </h3>
                       </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class=" fw-bold display-3 middle1">8</h2>
                            <h3>پایه هشتم </h3>
                        </a>
                    </div>
                </div>

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center h-100">
                       <a href="#" class="fg text-decoration-none">
                            <h2 class="fw-bold display-3 middle1">7</h2>
                            <h3>پایه هفتم </h3>
                        </a>
                    </div>
                </div>

                    {{--بعد کلاس ها --}}

                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic4.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+ 11,000 </h5>
                        <h5>گام به گام</h5>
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
                        <img src="{{asset('img/img-for-home/Pic5.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+ 6,000 </h5>
                        <h5>جزوات</h5>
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
                        <img src="{{asset('img/img-for-home/Pic7.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+ 9,000</h5>
                        <h5>ویدئو</h5>
                    </div>
                </div>
                <div class="col-6 md:col-4 lg:col-2">
                    <div class="bg-white rounded-6 shadow p-4 text-center br-ho h-100">
                        <img src="{{asset('img/img-for-home/Pic8.svg')}}" alt="">
                        <h5 class="fw-bold display-3 fg-accent">+1,800</h5>
                        <h5>سوالات متنی</h5>
                    </div>
                </div>


            </div>
        </div>
    </section>

@endsection
