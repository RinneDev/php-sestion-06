@extends('master')

@section('page_title')
    uplode
@endsection

@section('upload')

    <section class="row justify-content-center">

        <div class="col-12 col-lg-10 col-xl-9 text-center mb-4">

            <img src="{{ asset('img/Pic34-min.png') }}"
                 alt="ارسال محتوا"
                 class="img-fluid mb-3"
                 style="max-height: 360px;">

        </div>

    </section>

    <div class="container py-4 py-lg-5" dir="rtl">

        <div class="row justify-content-center">

            <div class="col-12 col-lg-10 col-xl-9">

                <div class="mb-4">
                    <h2 class="fw-bold mb-2">ارسال محتوا</h2>
                    <hr class="hr-border">
                </div>

                <form action="{{route('upload.store')}}"
                      method="post"
                      id="uploadForm">

                    <div class="row g-3 mb-3">

                        <div class="col-12 md:col-6 lg:col">
                            <input
                                type="text"
                                name="fullname"
                                id="fullname"
                                value="{{old("fullname")}}"
                                class="form-control rounded-4 py-3"
                                placeholder="نام و نام خانوادگی"
                                aria-label="نام و نام خانوادگی"
                                >
                            @error('fullname')
                                <span class="fg-danger ">
                                    {{$message}}
                                </span>
                            @enderror
                        </div>


                        <div class="col-12 md:col-6 lg:col">
                            <select
                                class="form-control rounded-4 py-3"
                                name="content_type"
                                id="contentType">

                                <option value="" disabled {{ old('content_type') ? '' : 'selected' }}>
                                    نوع محتوا را انتخاب کنید
                                </option>

                                <option value="note" {{ old('content_type') == 'note' ? 'selected' : '' }}>جزوه</option>
                                <option value="question" {{ old('content_type') == 'question' ? 'selected' : '' }}>نمونه سوال</option>
                                <option value="video" {{ old('content_type') == 'video' ? 'selected' : '' }}>ویدیو</option>

                            </select>

                            @error('content_type')
                                <span class="fg-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="col-12 md:col-6 lg:col">

                            <select
                                class="form-control rounded-4 py-3"
                                name="grade"
                                id="grade">

                                <option value="" disabled {{ old('grade') ? '' : 'selected' }}>
                                    انتخاب پایه
                                </option>

                                <option value="10" {{ old('grade') == '10' ? 'selected' : '' }}>دهم</option>
                                <option value="11" {{ old('grade') == '11' ? 'selected' : '' }}>یازدهم</option>
                                <option value="12" {{ old('grade') == '12' ? 'selected' : '' }}>دوازدهم</option>

                            </select>

                            @error('grade')
                                <span class="fg-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="col-12 md:col-6 lg:col">

                            <select
                                class="form-control rounded-4 py-3"
                                name="lesson"
                                id="lesson">

                                <option value="" selected>درس</option>

                            </select>
                            @error('lesson')
                                <span class="fg-danger">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                        <div class="col-12 md:col-6 lg:col">
                            <select
                                class="form-control rounded-4 py-3"
                                name="chapter"
                                   id="chapter">

                                <option value="" selected>
                                    فصل
                                </option>

                            </select>
                            @error('chapter')
                                <span class="fg-danger">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>

                    <p class="text-center fw-semibold my-3">
                        نمونه سوالات ارسالی که دارای پاسخنامه باشند منتشر می‌گردد
                    </p>

                    <div class="row mb-3 align-items-stretch gx-2">

                        <div class="col-12 d-none" id="videoSection">
                            <input
                                type="url"
                                name="video_url"
                                class="form-control rounded-6 my-6 fw-bold text-end "
                                placeholder="لینک ویدیو"
                            >

                        </div>

                        <div class="col-12 md:col-6">

                            <div class="border rounded-4 text-center
                                 h-100  d-flex flex-column align-items-center
                                 justify-content-center upload-d">

                                <h5 class="fw-bold mb-3">
                                    ارسال مجوز انتشار
                                </h5>

                                <input
                                    type="file"
                                    name="permission_file"
                                    id="permissionFile"
                                    class="form-control w-auto mb-3"
                                    accept=".pdf,.png,.jpeg,.jpg,.zip,.rar">

                                <a
                                    href="#"
                                    class="fg-accent text-decoration-none
                                    fw-semibold mb-2">
                                    نمونه مجوز انتشار
                                </a>

                                <small class="text-muted">
                                    max: 1 mg | png, jpeg, jpg, zip, rar
                                </small>

                            </div>

                        </div>

                        <div class="col-12 md:col-6" id="fileSection">

                            <div
                                class="border rounded-4 text-center
                                 h-100  d-flex flex-column
                                 align-items-center justify-content-center  upload-d">

                                <h5 class="fw-bold mb-3">
                                    فایل محتوا
                                </h5>

                                <input
                                    type="file"
                                    name="content_file"
                                    id="contentFile"
                                    class="form-control w-auto mb-3"
                                    accept=".pdf,.png,.jpeg,.jpg,.zip,.rar">

                                <small class="text-muted">
                                    max: 1 mg | png, jpeg, jpg, zip, rar
                                </small>

                            </div>

                        </div>





                    </div>

{{--                    <div class="row justify-content-center mt-3">--}}

{{--                        <div class="col-12 md:col-8 lg:col-6">--}}

{{--                            <input--}}
{{--                                type="text"--}}
{{--                                name="security_question"--}}
{{--                                id="securityQuestion"--}}
{{--                                class="form-control rounded-4 py-3"--}}
{{--                                placeholder="سوال امنیتی :   ">--}}
{{--                        </div>--}}

{{--                    </div>--}}

                    <div class="row justify-content-center mt-4">

                        <div class="col-12 md:col-8 lg:col-6">

                            <button
                                type="submit"
                                class="btn-outline
                                 theme-accent rounded-3
                                  py-2 w-100 fw-bold fs-4">
                                ارسال
                            </button>

                        </div>

                    </div>

                    <div class="text-center mt-4">

                        <a
                            href="#"
                            class="text-primary text-decoration-none fw-semibold">
                            ارتباط با پشتیبان
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="{{ asset('js/uplod-js.js') }}"></script>

@endsection
