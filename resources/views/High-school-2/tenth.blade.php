@extends('master')

@section('page_title')
    دروس پایه دهم
@endsection

@section('books')

    <section class="container my-5" dir="rtl">

            <div class="text-center mb-5">

                <h1 class="fw-bold mb-3">
                    دروس پایه دهم
                </h1>

            <p class="fw-bold mb-0 text-start">
                یکی از دروس پایه دهم را انتخاب کنید!
            </p>
                <hr class="hr-border"
                style="width: 17%;">
        </div>

        <div class="row g-3 container mb-12 ">
            @foreach($books as $book)



                    <article class="md:col-4 shadow-sm rounded-4">

                        <a href="{{route('books.show' , ['book' => $book->id])}}" class="text-decoration-none ">

                            <div class=" d-flex align-items-center gap-3">


                                <div class="col-6">
                                    <h5 class="fg-accent fw-bold mb-0">
                                        {{ $book['book_name'] }}
                                    </h5>
                                </div>
                                <div class="col-6">
                                    <img
                                        src="{{ asset('img/High-school-2/tenth/' . $book['image_url']) }}"
                                        alt="{{ $book['book_name'] }}"
                                        class="img-library"
                                    >

                                </div>

                            </div>

                        </a>

                    </article>



            @endforeach

        </div>

    </section>

@endsection

