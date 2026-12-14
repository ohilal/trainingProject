@extends('layouts.front.theme')


@section("content")
<div class="space"></div>

<!-- <div class="row mx-auto col-lg-9 col-sm-12">
   <div class="col-lg-4 col-sm-12 " >
    <div class="card shadow mb-4 border-bottom-info  mx-auto">
      
        <div class="card-body">
            <h4 class="text-nowrap text-darkteal">
            <img src="/front/img/choose3.png" class="img-fluid" alt="اختر" >

             اختر </h4>
             <div class="card-text">اختر الدورة التدريبية المناسبة لك</div>
        </div>
    </div>
</div>
<!------------------------------------------------------>
   <div class="col-lg-4 col-sm-12 " >
    <div class="card shadow mb-4 border-bottom-info  mx-auto">
     
        <div class="card-body">
            <h4 class="text-nowrap text-darkteal">
            <img src="/front/img/login.png" class="img-fluid" alt="اختر" >

               سجل </h4>
             <div class="card-text">سجل دخولك لتصفح تفاصيل الدورات  </div>
        </div>
    </div>
</div>
<!------------------------------------------------------>
   <div class="col-lg-4 col-sm-12 " >
    <div class="card shadow mb-4 border-bottom-info  mx-auto">
      
        <div class="card-body">
            <h4 class="text-nowrap text-darkteal">
            <img src="/front/img/enroll1.png" class="img-fluid" alt="اختر" >

               اشترك</h4>
                <div class="card-text">اشترك في الدورة التدريبية  </div>
        </div>
    </div>
</div>

</div> -->
<!---------------------------------------------------=== --> 
<div class="row mx-auto col-lg-9 col-sm-12 enrollment-steps">

    <div class="col-lg-4 col-sm-12">
        <div class="card step-card shadow mb-4 border-bottom-info mx-auto step-1">

            <div class="card-body text-center">

                <img src="/front/img/choose3.png"
                     class="step-icon img-fluid" style="height:82px;width:auto;">

                <h4 class="step-title text-nowrap text-darkteal">
                    اختر
                </h4>

                <div class="step-text card-text">
                    اختر الدورة التدريبية المناسبة لك
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-4 col-sm-12">
        <div class="card step-card shadow mb-4 border-bottom-info mx-auto step-2">

            <div class="card-body text-center">

                <img src="/front/img/login.png"
                     class="step-icon" style="height:82px;width:auto;">

                <h4 class="step-title text-nowrap text-darkteal">
                    سجل
                </h4>

                <div class="step-text card-text">
                    سجل دخولك لتصفح تفاصيل الدورات
                </div>

            </div>
        </div>
    </div>

    <div class="col-lg-4 col-sm-12">
        <div class="card step-card shadow mb-4 border-bottom-info mx-auto step-3">

            <div class="card-body text-center">

                <img src="/front/img/enroll1.png"
                     class="step-icon" style="height:82px; width:auto;">

                <h4 class="step-title text-nowrap text-darkteal">
                    اشترك
                </h4>

                <div class="step-text card-text">
                    اشترك في الدورة التدريبية
                </div>

            </div>
        </div>
    </div>

</div>
<!-- Projects Start -->
    <div class="container py-5 px-lg-5">
        <div class="wow fadeInUp" data-wow-delay="0.1s">

            <h1 class="text-center mb-5"> دورات  {{ $department?->title ?? 'الكل' }} </h1>
        </div>
        <div class="row mt-n2 wow fadeInUp" data-wow-delay="0.3s">
            <div class="col-12 text-center">     
            </div>
        </div>
        <div class="row g-3 ">
            <!-- course Start -->
                 @if(count($courses) > 0)
                <div class="container-xxl py-5">
                    <div class="container py-5 px-lg-5">
                        <div class="row g-4">
                             @forelse($courses as $course)
                                <x-front.course :course="$course"/>
                                 
                            @empty
                            @endforelse
                        </div>
                    </div>
                </div>
                @else
                    <p class="text-center">لا توجد دورات في هذا القسم حالياً.</p>
                @endif
            <!-- course End -->
       </div>
    </div>
</div>  
<hr/>
<!-- <h1>Courses in {{ $department?->title }}</h1>

<div class="row g-3 portfolio-container">
    @forelse($courses as $course)
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $course->title }}</h5>
                    <p class="card-text">{{ Str::limit($course->description, 100) }}</p>
                    <a href="{{ route('course.show', $course->id) }}" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
    @empty
        <p>No courses found for this department.</p>
    @endforelse
</div> -->
<!-- Projects End -->

@endsection