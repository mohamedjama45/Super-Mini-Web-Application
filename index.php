<?php

include 'db.php';


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $phone_number=$_POST['phone_number'];
    $position=$_POST['position'];
    $city_from=$_POST['city_from'];
    $city_to=$_POST['city_to'];
    $departure_day=$_POST['departure_day'];
     $departure_time=$_POST['departure_time'];

     $sql="insert into xogta (phone_number,position,city_from,city_to,departure_day,departure_time) values ('$phone_number','$position','$city_from','$city_to','$departure_day','$departure_time')";

   $result=$conn->query($sql);
     

}

$conn->close();


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        .img-fluid{
            border-radius: 30px;
        }
        .navbar-toggler:focus{
            outline: none;
            border: none;
        }
        .navbar-toggler{
            border: none;
              outline: none;
               padding: 0;  
        }
         body {
    overflow-x: hidden; /* stop horizontal scrolling */
  }
    </style>
</head>
<body>

    <!-- Qaybta Navbar -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-warning sticky-top">
        <div class="container">

            <a href="" class="navbar-brand text-black fw-bold fs-4">Company</a>

            <button class="navbar-toggler "data-bs-toggle="collapse" data-bs-target="#mainMenu">
                <img src="menus-removebg-preview.png" alt="" style="height: 35px;">
            </button>

            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav ms-auto">
                   <li class="nav-item">
                    <a href="" class="nav-link text-dark fw-bold">Home</a>
                   </li>
                   <li class="nav-item">
                    <a href="" class="nav-link text-dark fw-bold">About</a>
                   </li>
                   <li class="nav-item">
                    <a href="" class="nav-link text-dark fw-bold">Contact</a>
                   </li>
                   <li class="nav-item">
                    <a href="" class="nav-link text-dark fw-bold">Services</a>
                   </li>
                </ul>

            </div>

        </div>

    </nav>













    <!-- Qaybta Section 1 -->



    <div class="container mt-3">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="hero-section">
                    <h1 class="display-6 fw-bold mb-3">Raac oo Ku Safar Gobolada Puntland oo idil</h1>
                    <form action="index.php" method="post">

                         <label for="" class="form-label fw-bold">Gali Numberkaaga</label>
                         
                         <div class="input-group">
                            <span class="input-group-text">+25290</span>
                            <input type="text" class="form-control" name="phone_number">
                           
                         </div>


                          <label for="position" class="form-label fw-bold">Booska aad Rabto</label>
                            <select name="position" id="" class="form-control">
                                <option value="kursi_hore">Kursi hore-$35</option>
                                <option value="kursi_dhexe">Kursi dhexe-$25</option>
                                <option value="kursi_dambe">Kursi dambe-$20</option>
                            </select>

                         <label for="" class="form-label fw-bold"> Dooro Magaalada aad Ka safrayso</label>
                        <select class="form-control mb-3" name="city_from">
                            <option value="Garowe">Garowe</option>
                            <option value="Bosaso">Bosaso</option>
                            <option value="Qardho">Qardho</option>
                            <option value="Galkacyo">Galkacyo</option>
                        </select> 
                           
                        <label for="" class="form-label fw-bold"> Dooro Magaalada aad U safrayso</label>
                         <select class="form-control mb-3" name="city_to">Dooro Magaalada aad ka safrayso
                            <option value="Galkacyo">Galkacyo</option>
                            <option value="Bosaso">Bosaso</option>
                            <option value="Qardho">Qardho</option>
                            <option value="Garowe">Garowe</option>
                        </select>

                        <div class="row g-3">
                            <div class="col-lg-6 col-md-12 col-sm-12">
                               <label for="" class="form-label fw-bold">Maalinta Aad Baxayso</label>
                               <select class="form-control" name="departure_day">
                                
                                <option value="Sabti">Sabti</option>
                                 <option value="Axad">Axad</option>
                                  <option value="Isniin">Isniin</option>
                                   <option value="Talaado">Talaado</option>
                                    <option value="Arbaco">Arbaco</option>
                                     <option value="Khamiis">Khamiis</option>
                                      <option value="Jimce">Jimce</option>
                               </select>

                            </div>
                              <div class="col-lg-6 col-md-12 col-sm-12">
                               <label for="" class="form-label fw-bold">Wakhtiga Aad Baxayso</label>

                               <select class="form-control" name="departure_time">
                               
                                <option value="Birimo">Birimada ama Gaariga Koowaad</option>
                                 <option value="Sugunto">Suguntada ama Gaariga Labaad</option>
                                  
                               </select>
                               

                            </div>
                            

                        </div>

                      <button type="submit" class="btn btn-warning fw-bold mt-3">Hada Dalbo</button>
                         
                    </form>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12 mt-5">
                <img src="travel.jpg" class="img-fluid" alt="">
            </div>
        </div>
    </div>


    <!-- Qaybta Section 2 -->

   <div class="container">
    <h1 class="text-center mt-5 pt-4">Special Offers</h1>

   <div class="row pt-4 g-4">
     <div class="col-lg-4 col-md-6  col-sm-12">

     <div class="card border border-warning border-2">
     <img src="customer.jpg" alt="" class="card-img-top ">
     <div class="card-body">
        <h5 class="card-title fw-bold">Customer Service</h5>
        <p class="card-text">Waxaa kuu diyaar ah Shaqaale kuu adeegaya Kaana Caawinaya Dhamaan Waxyaalaha la Xiriira Safarkaaga Guulayso!</p>
        <p class="lead fw-bold">Opened</p>
     </div>

     </div>

     </div>


      <div class="col-lg-4 col-md-6  col-sm-12">

     <div class="card border border-warning border-2">
     <img src="taxi.jpg" alt="" class="card-img-top">
     <div class="card-body">
        <h5 class="card-title fw-bold">Dhaweeye Kuu diyaar ah</h5>
        <p class="card-text">Waxaa kuu diyaar ah dhaweeye kaasoo qaadaya goob kasta iyo goor kasta kuna Keenaya Xarunta si aadan uga daahin safarka</p>
        <p class="lead fw-bold">Free</p>
     </div>

     </div>

     </div>


      <div class="col-lg-4 col-md-6  col-sm-12">

     <div class="card border border-warning border-2">
     <img src="american-green-travel-nGz8rTToXto-unsplash.jpg" alt="" class="card-img-top">
     <div class="card-body">
        <h5 class="card-title fw-bold">Alaab u dir Magaalo kale</h5>
        <p class="card-text">Macmiil waxaa u diri kartaa alaab nooc walba magaalo kale aad rabto gudaha Puntland ku dir qiimo yar iyo dagdagsiimo oo hel jawaabta si dhakhso </p>
        <a href="dir_alaabta.php" class="btn btn-dark fw-bold">Dir Alaabta</a>
     </div>

     </div>

     </div>






  
  
  
  
    </div>


   </div>







   




    <!-- Qaybta section 3 -->




  <div style="background-color:#e9ecef; min-height:440px;">


    <div class="container mt-5 pt-5">
        

        <div class="row g-5">

        <div class="col-lg-5 col-md-12 col-sm-12 ">

        <img src="taxi.jpg" class="img-fluid" alt="">

        </div>

        <div class="col-lg-7 col-md-12 col-sm-12">
            <h2>The Biggest leading Road Travel Company</h2>
            <h6 class="lead fw-normal">Our road travel company is proud to be the number one choice for passengers across Puntland. With years of experience, we have built a strong reputation for providing safe, reliable, and comfortable travel services. Every journey is carefully planned, and our professional drivers are trained to ensure passengers arrive at their destinations on time and with peace of mind. What sets us apart from others is our dedication to customer satisfaction. We operate with modern buses, affordable ticket prices, and convenient booking options that make traveling easy for everyone.</h6>
        </div>

        </div>

    </div>


    </div>


<!-- Qaybta section 4 -->


<div class="container mt-5">
<div class="row g-2">

  <div class="col-lg-12 col-md-12 col-sm-12 text-center">
    <h1 class="fs-1 fw-bold ">What People Say About Us </h1>
    
  </div>


<div class="col-lg-3 col-md-12 col-sm-12 mt-3">
            <img src="sawir4.jpg" class="rounded-circle mt-3 " style="height:60px;width:60px; object-fit:cover; " alt="">

       <div class="card shadow mt-2 ms-2">

         
         <div class="card-body">
          <h6 class="card-text fw-normal">Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique facilis alias obcaecati, praesentium nesciunt commodi. Vitae reprehenderit voluptates, obcaecati minus ipsam rerum adipisci accusamus vel possimus culpa libero unde asperiores.</h6>
          <h6 class="card-title">David Seaman</h>
          <h6>Director of Gorod Academy</h6>
         </div>
       </div>
</div>


<div class="col-lg-3 col-md-12 col-sm-12 mt-3">
            <img src="sawir4.jpg" class="rounded-circle mt-3 " style="height:60px;width:60px; object-fit:cover; " alt="">

       <div class="card shadow mt-2 ms-2">

         
         <div class="card-body">
          <h6 class="card-text fw-normal">Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique facilis alias obcaecati, praesentium nesciunt commodi. Vitae reprehenderit voluptates, obcaecati minus ipsam rerum adipisci accusamus vel possimus culpa libero unde asperiores.</h6>
          <h6 class="card-title">David Seaman</h6>
          <h6>Director of Gorod Academy</h6>
         </div>
       </div>
</div>




<div class="col-lg-3 col-md-12 col-sm-12 mt-3">
            <img src="sawir4.jpg" class="rounded-circle mt-3 " style="height:60px;width:60px; object-fit:cover; " alt="">

       <div class="card shadow mt-2 ms-2">

         
         <div class="card-body">
          <h6 class="card-text fw-normal">Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique facilis alias obcaecati, praesentium nesciunt commodi. Vitae reprehenderit voluptates, obcaecati minus ipsam rerum adipisci accusamus vel possimus culpa libero unde asperiores.</h6>
          <h6 class="card-title">David Seaman</h6>
          <h6>Director of Gorod Academy</h6>
         </div>
       </div>
</div>




<div class="col-lg-3 col-md-12 col-sm-12 mt-3">
            <img src="sawir4.jpg" class="rounded-circle mt-3 " style="height:60px;width:60px; object-fit:cover; " alt="">

       <div class="card shadow mt-2 ms-1">

         
         <div class="card-body">
          <h6 class="card-text fw-normal">Lorem ipsum dolor sit amet consectetur adipisicing elit. Similique facilis alias obcaecati, praesentium nesciunt commodi. Vitae reprehenderit voluptates, obcaecati minus ipsam rerum adipisci accusamus vel possimus culpa libero unde asperiores.</h6>
          <h6 class="card-title">David Seaman</h6>
          <h6>Director of Gorod Academy</h6>
         </div>
       </div>
</div>







</div>
</div>










<!-- Qaybta Section 5 -->



<div style="min-height:390px; background-color:lightblue;">

<div class="container mt-5 pt-5" >
 <div class="row">

  
  <div class="col-lg-4 col-md-4 col-sm-4">
    <div>
      
      <h6>CALL US</h6>
      <h6>(+252) 90-7847877</h6>
    </div>
  </div>



  <div class="col-lg-4 col-md-4 col-sm-4">
    <h6>FOLLOW US ON</h6>
    <a href=""> <img src="tiktok.jpg" class="rounded-circle mb-3" style="height:30px; width:30px; object-fit:cover;" alt=""></a>
     <a href=""> <img src="facebook.png" class="rounded-circle mb-3" style="height:30px; width:30px; object-fit:cover;" alt=""></a>
    
      <a href=""> <img src="instagram.png" class="rounded-circle mb-3" style="height:30px; width:30px; object-fit:cover;" alt=""></a>

       <a href=""> <img src="whatsapp.png" class="rounded-circle mb-3" style="height:30px; width:30px; object-fit:cover;" alt=""></a>
   
 
  </div>


  <div class="col-lg-4 col-md-4 col-sm-4">
    <h4></h4>
    <a href=""> <img src="mastercard.jpg" class="rounded mb-3" style="height:45px; width:45px; object-fit:cover;" alt=""></a>
     <a href=""> <img src="visa.png" class="rounded mb-3" style="height:45px; width:45px; object-fit:cover;" alt=""></a>
      <a href=""> <img src="4.jpg" class="rounded mb-3" style="height:45px; width:45px; object-fit:cover;" alt=""></a>
       <a href=""> <img src="5.png" class="rounded mb-3" style="height:45px; width:45px; object-fit:cover;" alt=""></a>
        <a href=""> <img src="7.png" class="rounded mb-3" style="height:45px; width:45px; object-fit:cover;" alt=""></a>
       
    
   
  </div>





  <hr>




</div>


<div class="row mt-5">
  

<div class="col">

<h5>Head Quarter</h5>
<p>1da August,Garowe</p>
<h6>company@gmail.com</h6>

</div>


<div class="col">

<h5>Information</h5>
<h6>Home</h6>
<h6>Blog</h6>
<h6>About</h6>
<h6>Contact</h6>
</div>


<div class="col">

<h5>Services</h5>
<h6>Dhaweeye</h6>
<h6>Packages</h6>
<h6>Call alert</h6>
<h6>Contact</h6>
</div>

<div class="col">

<h5>Categories</h5>
<h6>Platform</h6>
<h6>Plans & Pricing</h6>
<h6>Personal Manager</h6>
<h6>Documention</h6>
</div>

















</div>

<hr>

<div class="row text-center mt-5">
  <h6>Copyright@2025 All Rights Reversed</h6>
</div>












</div>



    <script src="bootstrap.bundle.min.js"></script>
</body>
</html>