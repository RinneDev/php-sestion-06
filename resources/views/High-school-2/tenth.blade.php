
@extends('master')
@section('page_title')
  tenth
@endsection
@section('tenth-books')
<section class="container my-12">

    <div class="d-flex justify-content-center">
        <h1>دروس پایه دهم </h1>
    </div>

    <div class="row">

        @foreach($books as $book)
            <article class="md:col-4 mb-4 md:mb-0">
                <div class="card rounded-4 overflow-hidden">
                    <div class="card-body d-flex align-items-center g-3">

                        <img src="{{asset('img/tenth/' . $book['image_url'] ) }}"
                             alt="{{ $book['book_name']}}"
                             height="20%"
                             width="20%"
                        >

                        <h4 class="fg-primary mb-0">{{$book['book_name']}}</h4>

                    </div>
                </div>
              </article>
        @endforeach
     </div>

</section>

@endsection
