<!DOCTYPE html>
<!-- saved from url=(0036)https://themewagon.github.io/meyawo/ -->
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Start your development with Meyawo landing page.">
    <meta name="author" content="Devcrud">
    <title>Muhammad Younis Portfolio</title>
    
    <!-- font icons -->
    <link rel="stylesheet" href="{{ asset('') }}assets/themify-icons.css">
    <!-- Bootstrap + Meyawo main styles -->
    <link rel="stylesheet" href="{{ asset('') }}assets/meyawo.css">
</head>

<body data-spy="scroll" data-target=".navbar" data-offset="40" id="home">

    @include('navbar')
   
    @include('header')
   
    @include('about')
   
  
  
    <!-- service section -->
    <!-- service section -->
     @include('service')
   
    <!-- end of service section -->
    <!-- end of service section -->

    <!-- portfolio section -->
     @include('portfolio')
   
    <!-- end of portfolio section -->

    <!-- pricing section -->
   @include('pricing')
   
<!-- end of pricing section -->

    <!-- section -->
    <section class="section-sm bg-primary">
        <!-- container -->
        <div class="container text-center text-sm-left">
            <!-- row -->
            <div class="row align-items-center">
                <div class="col-sm offset-md-1 mb-4 mb-md-0">
                    <h6 class="title text-light">Want to work with me?</h6>
                    <p class="m-0 text-light">Always feel Free to Contact &amp; <a href="{{ url('/contact') }}" class="btn btn-primary btn-rounded mt-3">Hire Me</a></p>
                </div>
                <div class="col-sm offset-sm-2 offset-md-3">
                    <button class="btn btn-lg my-font btn-light rounded">Hire Me</button>
                </div>
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </section> <!-- end of section -->

    <!-- testimonial section -->
   @include('testimonial')
   
 <!-- end of testimonial section -->

    <!-- blog section -->
    <section class="section" id="blog">
    <!-- container -->
    <div class="container text-center">
        <p class="section-subtitle">Recent Posts</p>
        <h6 class="section-title mb-6">Blog</h6>

        <!-- blog-wrapper -->
        <div class="blog-card">
            <div class="blog-card-header">
                <img src="{{ asset('') }}assets/img-1.jpg" class="blog-card-img"
                    alt="Web development tips blog">
            </div>
            <div class="blog-card-body">
                <h5 class="blog-card-title">5 Tips to Improve Your Website Design</h5>

                <p class="blog-card-caption">
                    <a href="#">By: Admin</a>
                    <a href="#"><i class="ti-heart text-danger"></i> 120</a>
                    <a href="#"><i class="ti-comment"></i> 45</a>
                </p>

                <p>If you want your website to stand out, focus on clean layouts, mobile-friendly design, fast loading speed, clear navigation, and attractive visuals.</p>

                <p><b>Good design creates trust and keeps visitors engaged.</b></p>

                <a href="#" class="blog-card-link">Read more <i class="ti-angle-double-right"></i></a>
            </div>
        </div><!-- end of blog wrapper -->

        <!-- blog-wrapper -->
        <div class="blog-card">
            <div class="blog-card-header">
                <img src="{{ asset('') }}assets/img-2.jpg" class="blog-card-img"
                    alt="Laravel project blog">
            </div>
            <div class="blog-card-body">
                <h5 class="blog-card-title">Why Choose Laravel for Your Next Project?</h5>

                <p class="blog-card-caption">
                    <a href="#">By: Admin</a>
                    <a href="#"><i class="ti-heart text-danger"></i> 98</a>
                    <a href="#"><i class="ti-comment"></i> 30</a>
                </p>

                <p>Laravel makes web development faster and more secure. It has powerful features like authentication, APIs, database management, and a strong community.</p>

                <p><b>Perfect choice for startups and growing businesses.</b></p>

                <a href="#" class="blog-card-link">Read more <i class="ti-angle-double-right"></i></a>
            </div>
        </div><!-- end of blog wrapper -->

    </div><!-- end of container -->
</section>
<!-- end of blog section -->

    <!-- contact section -->
@include('contact')
    <!-- footer -->
 
    @include('footer')

</body>

</html>
