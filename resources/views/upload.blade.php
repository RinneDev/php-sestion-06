
@extends('master')

@section('upload')

    <div class="container" dir="rtl">

        {{-- عکس  --}}
        <div class="d-flex justify-content-center align-items-center">
            <img src="{{ asset('image/Pic34-min.png') }}"
                 alt=""
                 class="upload-img">
        </div>

        <h1 class="fw-bold">ارسال محتوا</h1>
        <hr class="hr-border">


        <div class="row g-3 mb-5" dir="rtl">

            <div class="col-12 md:col-6 xl:col">
                <input type="text"
                       placeholder="نام و نام خانوادگی"
                       class="form-control rounded-4 py-3">
            </div>

            <div class="col-12 md:col-6 xl:col">
                <select class="form-control rounded-4 py-3">
                    <option selected disabled>نوع محتوا را انتخاب کنید</option>
                    <option>جزوه</option>
                    <option>نمونه سوال</option>
                    <option>ویدیو</option>
                </select>
            </div>

            <div class="col-12 md:col-6 xl:col">
                <select class="form-control rounded-4 py-3" id="grade">
                    <option selected disabled value="">مقطع</option>
                    <option value="10">دهم</option>
                    <option value="11">یازدهم</option>
                    <option value="12">دوازدهم</option>
                </select>
            </div>

            <div class="col-12 md:col-6 xl:col">
                <select class="form-control rounded-4 py-3" id="lesson" disabled>
                    <option selected disabled value="">درس</option>
                </select>
            </div>

            <div class="col-12 md:col-6 xl:col">
                <select class="form-control rounded-4 py-3" id="chapter" disabled>
                    <option selected disabled value="">فصل</option>
                </select>
            </div>

        </div>


    </div>

@endsection
