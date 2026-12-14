@extends('layouts.front.theme')


@section("content")
<div class="space"></div>

<div class="row mx-auto">
   <div class="col-lg-3 col-sm-12 " >
    <div class="card shadow mb-4 border-bottom-info  mx-auto">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between"></div>
        <div class="card-body">
            <h4 class="text-nowrap">
            <img src="/front/img/choose3.png" class="img-fluid" alt="اختر" style="max-width:75px;">

             اختر الدورة التدريبية</h4>
        </div>
    </div>
</div>
<!------------------------------------------------------>
   <div class="col-lg-3 col-sm-12 " >
    <div class="card shadow mb-4 border-bottom-info  mx-auto">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between"></div>
        <div class="card-body">
            <h4 class="text-nowrap">
            <img src="/front/img/choose3.png" class="img-fluid" alt="اختر" style="max-width:75px;">

             اختر الدورة التدريبية</h4>
        </div>
    </div>
</div>
<!------------------------------------------------------>
   <div class="col-lg-3 col-sm-12 " >
    <div class="card shadow mb-4 border-bottom-info  mx-auto">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between"></div>
        <div class="card-body">
            <h4 class="text-nowrap">
            <img src="/front/img/choose3.png" class="img-fluid" alt="اختر" style="max-width:75px;">

             اختر الدورة التدريبية</h4>
        </div>
    </div>
</div>
<!------------------------------------------------------>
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