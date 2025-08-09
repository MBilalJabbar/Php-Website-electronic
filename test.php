<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<!-- font awsome cdn -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" type="text/css" href="main.css">
  </head>
  <body>

<nav class="navbar navbar-expand-lg navbar bg-dark nav_start" data-bs-theme="dark">
  <div class="container-fluid header_all">
    <a class="navbar-brand ms-4" href><i class="fa-regular fa-lightbulb bulb-icon"></i>
<b class="bulb-elec">ElecTrion</b></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 header_btn ul_media">
        <li class="nav-item">
          <a class="nav-link active nav_link_btn" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav_link_btn" aria-current="page" href="#about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav_link_btn" aria-current="page" href="#ser">Service</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav_link_btn" aria-current="page" href="#team">Team</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav_link_btn" aria-current="page" href="#blog">Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav_link_btn" aria-current="page" href="#contact">Contact</a>
        </li>
        
      </ul>
      <form class="d-flex me-5" role="search">
        <div class="">
        <i class="fa-solid fa-phone phone-icon"></i>
        <i class="text-light phone-hov">(03)24-<span style="color: #ff7617;">7</span>144175</i>
        </div>
        <!-- <a href="" class="btn btn-outline-success me-2">SiGnup</a>
        <a href="" class="btn btn-outline-success">LoGin</a> -->
      </form>
    </div>
  </div>
</nav>

<!-- carousle -->
<div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/0.1.jpg" class="d-block w-100" height="600px" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h2>Need any help we are ready for you</h2>
        <p>Ac mi duis mollis. Sapiente? Scelerisque quae, penatibus? Suscipit class corporis nostra rem quos voluptatibus habitant? Fames, vivamus minim nemo enim, gravida lobortis quasi, eum.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="img/0.2.jpg" class="d-block w-100" height="600px" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h2>The Future of Electric Transportation</h2>
        <p>Ac mi duis mollis. Sapiente? Scelerisque quae, penatibus? Suscipit class corporis nostra rem quos voluptatibus habitant? Fames, vivamus minim nemo enim, gravida lobortis quasi, eum.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="img/0.3.jpg" class="d-block w-100" height="600px" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h2>Future Electric Power and Renewables</h2>
        <p>Ac mi duis mollis. Sapiente? Scelerisque quae, penatibus? Suscipit class corporis nostra rem quos voluptatibus habitant? Fames, vivamus minim nemo enim, gravida lobortis quasi, eum.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <!-- <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span> -->
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <!-- <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span> -->
  </button>
</div>

<!-- service seccetion -->
<div class="container">
  <div>
<h4 class="text-center my-4" style="color: #ff7617;">OuR Service</h4>
<h1 class="text-center my-4" id="ser">We Are The Professional<br> Electric Service</h1>
</div>
  <div class="row row-cols-1 row-cols-md-3 g-4">
  <div class="col">
    <div class="card h-100 ser-card">
      <i class="fa-regular fa-lightbulb Service-icon"></i>
      
      <div class="card-body">
        <h5 class="card-title ser-heading">Lighting Upgrades</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card h-100 ser-card">
      <i class="fa-brands fa-empire Service-icon"></i>
      <div class="card-body">
        <h5 class="card-title ser-heading">Electric Installation</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card h-100 ser-card">
      <i class="fa-solid fa-power-off Service-icon"></i>
      <div class="card-body">
        <h5 class="card-title ser-heading">Electrical Panels</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card h-100 ser-card">
     <i class="fa-solid fa-gear Service-icon"></i>
      <div class="card-body">
        <h5 class="card-title ser-heading">Electrical Maintenance</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card h-100 ser-card">
      <i class="fa-regular fa-floppy-disk Service-icon"></i>
      <div class="card-body">
        <h5 class="card-title ser-heading">Safety Inspections</h5>
        <p class="card-text ser-para">This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card h-100 ser-card">
      <i class="fa-solid fa-clock-rotate-left Service-icon"></i>
      <div class="card-body">
        <h5 class="card-title ser-heading">Heating Service</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</div>
</div>

<!-- about -->
<div class="container">
  <h4 class="text-center my-4" style="color: #ff7617;" id="about">ABOUT US</h4>
  <div class="row">
    <div class="col-md-6 col-12">
      <img src="img/3.jpg" class="abt_set_img col-12">
    </div>

    <div class="col-md-6 col-12">
      <h1>
Your Trusted Electrical Services With Care</h1>
      <p class="abt-para">Our electrical services are provided with care and attention to detail to ensure safety and reliability.We are a trusted and experienced team of licensed electricians who prioritize customer satisfaction.</p>
      <p class="abt-para"><i class="fa-solid fa-check phone-icon"></i>Retrofits & Repair</p>
 <p><i class="fa-solid fa-check phone-icon"></i>New Installation</p>
 <p><i class="fa-solid fa-check phone-icon"></i>Design & Build</p>
 <p><i class="fa-solid fa-check phone-icon"></i>Rapid Dispatch</p>
 <a href="" class="btn read-btn-outline">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
    </div>

  </div>
</div>



<div class="container">
  <div class="row about_h2 mt-5 bg_oran p-4 mx-0">

    <div class="col-md-4">
      <div class="about_h2i row">
        <div class="col-md-6">
          <div class="about_h2il">
            <h3 class="mb-0 d-inline-block bg-white col_oran rounded-circle text-center"><b class="m50">55%</b></h3>
          </div>
        </div>

        <div class="col-md-6">
          <div class="about_h2il">
            <div class="mb-0 d-inline-block text-light text-center my-5"><h3>Success Full Project</h3></div>
          </div>
        </div>
      </div>
    </div>

      <div class="col-md-4">
      <div class="about_h2i row">
        <div class="col-md-6">
          <div class="about_h2il">
            <h3 class="mb-0 d-inline-block bg-white col_oran rounded-circle text-center"><b class="m50">65%</b></h3>
          </div>
        </div>

        <div class="col-md-6">
          <div class="about_h2il">
            <div class="mb-0 d-inline-block text-light text-center my-5"><h3>Experienced
                Staff</h3></div>
          </div>
        </div>
      </div>
    </div>

      <div class="col-md-4">
      <div class="about_h2i row">
        <div class="col-md-6">
          <div class="about_h2il">
            <h3 class="mb-0 d-inline-block bg-white col_oran rounded-circle text-center"><b class="m50">50%</b></h3>
          </div>
        </div>

         <div class="col-md-6">
          <div class="about_h2il">
            <div class="mb-0 d-inline-block text-light text-center my-5"><h3>Satisfied
                Clients</h3></div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>



<!-- services seccition -->
<div class="container">
  <div class="row my-5">
    <div class="col-md-4 col-12">
      <h1>We Are A Full Service Electric Contractor</h1>
      <p class="abt-para">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
      <a href="" class="btn read-btn-outline">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
    </div>

     <div class="col-md-4">
      <img src="img/5.jpg" class="abt_set_img col-12">
    </div>

     <div class="col-md-4 col-12">
      <div class="row">
      <div class="col-md-2">
        <i class="fa-solid fa-plug-circle-bolt icon-plug"></i>
      </div>
      <div class="col-md-10">
        <h2>Affordable Price</h2>
        <p>Our affordable electric services, you can have peace of mind.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <hr>

      <div class="col-md-2">
        <i class="fa-solid fa-house-chimney icon-plug"></i>
      </div>
      <div class="col-md-10">
        <h2>Affordable Price</h2>
        <p>Our affordable electric services, you can have peace of mind.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
        <hr>

      <div class="col-md-2">
        <i class="fa-solid fa-shuffle icon-plug"></i>
      </div>
      <div class="col-md-10">
        <h2>Affordable Price</h2>
        <p>Our affordable electric services, you can have peace of mind.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      </div>
    </div>

  </div>
</div>



<div class="container">
  <div class="row about_h2 mt-5 bg_white p-4 mx-0">
   <h4 class="text-center my-4" style="color: #ff7617;">OUR SERVICE</h4>
   <h1 class="text-center my-4">We Are The Professional<br> Electric Service</h1>

    <div class="col-md-3">
      <div class="about_h2i row">
        <div class="col-md-">
          <div class="about_h2il">
            <h3 class="mb-0 d-inline-block bg-white col_oran rounded-circle text-center"><i class="fa-solid fa-plug icon-plug m50"></i></h3>
            <h3>Security System</h3>
            <p class="abt-para">Our experienced electricians can ensure that your security system is operating properly</p>
          </div>
        </div>

        <!-- <div class="col-md-6">
          <div class="about_h2il">
            <div class="mb-0 d-inline-block text-dark text-center my-5"><h3>Success Full Project</h3></div>
          </div>
        </div> -->
      </div>
    </div>

      <div class="col-md-3">
      <div class="about_h2i row">
        <div class="">
          <div class="about_h2il">
            <h3 class="mb-0 d-inline-block bg-white col_oran rounded-circle text-center"><i class="fa-solid fa-fire-flame-curved icon-plug m50"></i></h3>
            <h3>Heating System</h3>
            <p class="abt-para">Our experienced electricians can ensure that your security system is operating properly</p>
          </div>
        </div>

        <!-- <div class="col-md-6">
          <div class="about_h2il">
            <div class="mb-0 d-inline-block text-dark text-center my-5"><h3>Experienced
                Staff</h3></div>
          </div>
        </div> -->
      </div>
    </div>

      <div class="col-md-3">
      <div class="about_h2i row">
        <div class="">
          <div class="about_h2il">
            <h3 class="mb-0 d-inline-block bg-white col_oran rounded-circle text-center"><i class="fa-brands fa-get-pocket icon-plug m50"></i></h3>
            <h3>Air Conditioning</h3>
            <p class="abt-para">Our experienced electricians can ensure that your security system is operating properly</p>
          </div>
        </div>

         <!-- <div class="col-md-6">
          <div class="about_h2il">
            <div class="mb-0 d-inline-block text-dark text-center my-5"><h3>Satisfied
                Clients</h3></div>
          </div>
        </div>
 -->
      </div>
    </div>


      <div class="col-md-3">
      <div class="about_h2i row">
        <div class="">
          <div class="about_h2il">
            <h3 class="mb-0 d-inline-block bg-white col_oran rounded-circle text-center"><i class="fa-solid fa-lightbulb icon-plug m50"></i></h3>
            <h3>Electrical Service</h3>
            <p class="abt-para">Our experienced electricians can ensure that your security system is operating properly</p>
          </div>
        </div>

        <!--  <div class="col-md-6">
          <div class="about_h2il">
            <div class="mb-0 d-inline-block text-dark text-center my-5"><h3>Satisfied
                Clients</h3></div>
          </div>
        </div> -->

      </div>
    </div>
  </div>
</div>


<!-- team seccition -->
<div class="container">
  <div class="row">
    <h4 class="text-center my-4" style="color: #ff7617;" id="team">MEET OUR TEAM</h4>
    <h1 class="text-center my-2">  Our Expert And Professional<br>Electrician Staff</h1>
<div class="col-md-4">
  <div class="card" style="width: 18rem; border: none;">
  <img src="img/2.jpg" class="card-img-top abt_img col-12" style="width: 383px; height: 352px;" alt="...">
  <div class="card-body">
    <h3 class="my-2 text-center">ALI RAZA</h3>
  </div>
</div>
</div>

<div class="col-md-4">
  <div class="card" style="width: 18rem; border:none;">
  <img src="img/0.jpg" class="card-img-top abt_img col-12" style="width: 383px; height: 352px;" alt="...">
  <div class="card-body">
    <h3 class="my-2 text-center">Subhan</h3>
  </div>
</div>
</div>

<div class="col-md-4">
  <div class="card" style="width: 18rem; border:none;">
  <img src="img/0.5.jpg" class="card-img-top abt_img col-12" style="width: 383px; height: 352px;" alt="...">
  <div class="card-body">
    <h3 class="my-2 text-center">Rana Usman</h3>
  </div>
</div>
</div>

  
  </div>
</div>


<div class="container">
  <div>
<h4 class="text-center mt-5" style="color: #ff7617;" id="blog">OUR BLOG </h4>
<h1 class="text-center my-2">Our Latest News</h1>
</div>
  <div class="row row-cols-1 row-cols-md-3 g-4">
  <div class="col">
    <div class="card h-100 ser-card">
      <img src="img/13.jpg" class="card-img-top" alt="...">
      <div class="bottom-0 ps-4 pos-absolute">
        <h3 class="mb-0 d-inline-block bg-white text-center bolg_h">18</h3>
      </div>
      <div class="card-body pos-reletive">
        <div class="bottom-0 ps-4 pos-absolute">
        <h5 class="mb-0 d-inline-block text-light text-center bolg_p">Apr 2024</h5>
      </div>
        <h5 class="card-title ser-heading mt-5">Lighting Upgrades</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card h-100 ser-card">
      <img src="img/14.jpg" class="card-img-top" alt="...">
      <div class="bottom-0 ps-4 pos-absolute">
        <h3 class="mb-0 d-inline-block bg-white text-center bolg_h">19</h3>
      </div>
      <div class="card-body pos-reletive">
        <div class="bottom-0 ps-4 pos-absolute">
        <h5 class="mb-0 d-inline-block text-light text-center bolg_p">Apr 2024</h5>
      </div>
        <h5 class="card-title ser-heading mt-5">Electric Installation</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card h-100 ser-card">
      <img src="img/15.jpg" class="card-img-top pos-reletive" alt="...">
      <div class="bottom-0 ps-4 pos-absolute">
        <h3 class="mb-0 d-inline-block bg-white text-center bolg_h">21</h3>
      </div>
      <div class="card-body pos-reletive">
        <div class="bottom-0 ps-4 pos-absolute">
        <h5 class="mb-0 d-inline-block text-light text-center bolg_p">Apr 2024</h5>
      </div>
        <h5 class="card-title ser-heading mt-5">Electrical Panels</h5>
        <p class="card-text ser-para">Lighting upgrades refer to the installation or replacement of lighting fixtures, bulbs, and controls in improve energy efficiency.</p>
        <a href="" class="btn read-btn">READ MORE  <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

 
</div>
</div>

<!-- footer -->
<div class="container-fluid bg-dark py-4 mt-5" id="contact">
<div class="container bg-dark">
  <div class="row my-5 bg_oran">

    <div class="col-md-7">
      <h1 class="text-light"><i class="fa-solid fa-envelope"></i>Latest Updates Subscribe To Our Newsletter</h1>
    </div>
    <div class="col-md-5">
       <form class="d-flex my-3" role="search">
        <input class="form-control"style="border: none; border-radius: 0px; height:50px; width:360px;" type="search" placeholder="Enter Email" aria-label="Search">
        <button class="btn btn-success bg-dark" style="border: none; border-radius: 0px; width:160px;" type="submit">SUBSCRIBE</button>
      </form>
    </div>
  
  </div>

  <div class="row">
    <div class="col-md-4"><i class="fa-regular fa-lightbulb bulb-icon"></i>
<b class="bulb-elec text-light">ElecTrion</b>
<p class="footer_p my-4">with regard to most service,electrik provides a wide range of electrical service with best the quickest turnaround times</p>
<div>
  <i class="fa-brands fa-facebook footer_icon me-3"></i>
  <i class="fa-brands fa-twitter footer_icon me-3"></i>
  <i class="fa-brands fa-linkedin-in footer_icon me-3"></i>
  <i class="fa-brands fa-instagram footer_icon"></i>
</div>
</div>

    <div class="col-md-2">
      <b class="our_ser text-light">Our Services</b>
      <p class="text-light"><i class="fa-solid fa-chevron-right f_color me-2"></i> Electrical Panels</p>

      <p class="text-light"><i class="fa-solid fa-chevron-right f_color me-2"></i> Electrical Repairs</p>

      <p class="text-light"><i class="fa-solid fa-chevron-right f_color me-2"></i> Heating Service</p>

      <p class="text-light"><i class="fa-solid fa-chevron-right f_color me-2"></i> Lighting Upgrades</p>

      <p class="text-light"><i class="fa-solid fa-chevron-right f_color me-2"></i> Power Outlets</p>

      <p class="text-light"><i class="fa-solid fa-chevron-right f_color me-2"></i> Contact Us</p>
    </div>

    <div class="col-md-3">
      <b class="our_ser text-light">Address</b>
      <p class="footer_p my-1">Feel free to contact and reach us <br>!!</p>
      <p class="text-light"><i class="fa-solid fa-phone f_color me-2"></i>Office: +923247144175</p>

      <p class="text-light"><i class="fa-solid fa-envelope f_color me-2"></i>info@gmail.com</p>

      <p class="text-light"><i class="fa-duotone fa-solid fa-map-location-dot f_color me-2"></i> Raja Town, Pakistan</p>

      <p class="text-light"><i class="fa-brands fa-whatsapp f_color me-2"></i>Chat: +92324-<span style="color: #ff7617;">7</span>144175</p>

    </div>

    <div class="col-md-3">
      <b class="our_ser text-light">Newsletter</b>
      <form>
        <input type="text" class="my-3 footer_form text-light" name="username" placeholder="Name">
        <input type="email" name="email" class="my-3 footer_form" placeholder="Email">
        <a href="" class="btn footer_form_btn read-btn-outline">SUBSCRIBE</a>
      </form>
    </div>
  </div>
</div>

</div>

<div class="bg_oran mt-0 p-3">
  <h4 class="text-center text-light">Copyright Electric Coding Forum 2<span class="text-dark">0</span>2<span class="text-dark">4</span> || All rights reserved</h4>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>