<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Landing Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

  <?php include("../includes/header.php"); ?>

  <!-- Navigation / Links Below Notice -->
<nav class="bg-white shadow-md py-4 mt-6">
  <div class="container mx-auto flex flex-wrap items-center justify-center md:justify-between px-4">
    <!-- Links -->
    <div class="flex flex-wrap items-center space-x-8 font-semibold text-gray-700">
      <a href="#home" class="hover:text-blue-600">Home</a>
      <a href="#about-us" class="hover:text-blue-600">About Us</a>
      <a href="#curriculum" class="hover:text-blue-600">Curriculum</a>
      <a href="#administration" class="hover:text-blue-600">Administration</a>
      <a href="#facilities" class="hover:text-blue-600">Facilities</a>
      <a href="#gallery" class="hover:text-blue-600">Gallery</a>
      <a href="#notice-board" class="hover:text-blue-600">Notice Board</a>
      <a href="#contact" class="hover:text-blue-600">Contact</a>
    </div>

     <!-- Admission Button -->
    <div class="mt-4 md:mt-0">
      <a href="#admission" class="bg-red-600 text-white font-semibold px-4 py-2 rounded hover:bg-red-700 transition">Admission</a>
    </div>
  </div>
</nav>
<section class="container mx-auto py-8 px-6 bg-blue-100 rounded-lg">
  <div class="grid md:grid-cols-2 gap-8 items-center">

    <!-- Notice Board -->
    <div>
      <h2 class="text-2xl font-bold mb-4 text-gray-800">Notice Board</h2>
      <div class="relative h-24 overflow-hidden">
        <div id="notice-carousel" class="absolute top-0 left-0 w-full transition-transform duration-500"></div>
      </div>
    </div>


  </div>
</section>

<script>
async function loadNotices() {
    const response = await fetch('notice.php');
    const notices = await response.json();
    const carousel = document.getElementById('notice-carousel');
    carousel.innerHTML = '';

    notices.forEach(notice => {
        const div = document.createElement('div');
        div.className = 'p-4 bg-gray-100 rounded-lg shadow flex justify-between items-center mb-2';
        div.innerHTML = `<p>${notice.notice_text}</p>`;
        carousel.appendChild(div);
    });

    let noticeIndex = 0;
    const noticeHeight = 88;
    setInterval(() => {
        noticeIndex++;
        if (noticeIndex >= notices.length) noticeIndex = 0;
        carousel.style.transform = `translateY(-${noticeIndex * noticeHeight}px)`;
    }, 3000);
}
loadNotices();
</script>

    <!-- Elegant Edexcel Intro Text -->
    <div class="bg-gray-100 p-8 rounded-lg shadow-lg flex flex-col justify-center h-full">
      <h1 class="text-3xl md:text-4xl font-extrabold mb-4 text-gray-800">
        Edexcel Learning Center
      </h1>
      <h2 class="text-xl md:text-2xl font-semibold mb-6 text-gray-700">
        Excellence in International Education
      </h2>
      <p class="text-gray-600 text-lg md:text-xl leading-relaxed mb-6">
        Nurturing young minds through the Edexcel curriculum, we guide students to excel in IGCSE, A-Level, and vocational pathways.  
        Focused on knowledge, skills, and critical thinking, we prepare students for global opportunities and lifelong learning.
      </p>
    
<a href="#campus" 
   class="inline-flex items-center bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 px-4 rounded shadow transition duration-300 max-w-max">
   Explore our campus
   <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
   </svg>
</a>


    </div>

  
<div class="h-96 md:h-[28rem] rounded-lg overflow-hidden shadow-lg relative">
  <img id="slideshow" 
       src="images/image1.avif"
       alt="Student Image" 
       class="w-full h-full object-cover rounded-lg transition-opacity duration-700 ease-in-out">
</div>

    
  </div>
</section>


<script>
const images = [
  "images/image1.avif",
  "images/image2.avif",
  "images/image3.avif",
  "images/image4.avif",
  "images/image5.jpeg"
];

let slideIndex = 0;
const slideshow = document.getElementById("slideshow");

setInterval(() => {
  slideIndex = (slideIndex + 1) % images.length;  
  slideshow.src = images[slideIndex];
}, 1500); 
</script>


<!-- Mission & Vision -->
<section id="about" class="container mx-auto py-12 px-6 grid md:grid-cols-2 gap-8 items-center">
  
  <!-- Image Column -->
  <div class="h-96 md:h-[28rem] rounded-lg overflow-hidden shadow-lg">
    <img src="images/image6.avif" 
         alt="Mission and Vision" 
         class="w-full h-full object-cover rounded-lg">
  </div>
  
  <!-- Text Column -->
  <div>
    <h2 class="text-3xl font-bold mb-4">Our Mission & Vision</h2>
    <p class="text-gray-700 mb-2">
      Our mission is to provide top-tier education with modern facilities and a focus on character development.
    </p>
    <p class="text-gray-700 mb-4">
      Our vision is to nurture future leaders who excel academically and socially.
    </p>

   

    <ul class="space-y-2">
      <li class="flex items-center">
        <span class="inline-block w-3 h-3 bg-yellow-400 rounded-full mr-3"></span>
        <span class="text-gray-700 font-medium">Holistic Learning: Academics, character, activities.</span>
      </li>
      <li class="flex items-center">
        <span class="inline-block w-3 h-3 bg-yellow-400 rounded-full mr-3"></span>
        <span class="text-gray-700 font-medium">Expert Teachers: Personalized, passionate, experienced.</span>
      </li>
      <li class="flex items-center">
        <span class="inline-block w-3 h-3 bg-yellow-400 rounded-full mr-3"></span>
        <span class="text-gray-700 font-medium">Modern Facilities: Classrooms, labs, sports.</span>
      </li>
    </ul>
  </div>
  
</section>



 <!-- Courses Section -->
<section id="courses" class="container mx-auto py-12 px-6">
  <h2 class="text-3xl font-bold mb-8 text-center">Explore Our World's Best Courses</h2>

  <div class="grid md:grid-cols-3 gap-6">
    
  
    <div class="rounded-lg overflow-hidden shadow-lg bg-white flex flex-col">
      <img src="images/primary.avif" alt="Primary" class="w-full h-60 object-cover">
      <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
          <h3 class="text-xl font-bold mb-2">Primary</h3>
          <p class="text-gray-700 mb-4">Foundational learning with interactive activities to build strong academic and personal skills.</p>
        </div>
        <a href="#enroll" class="inline-flex items-center justify-center bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 px-4 rounded shadow transition duration-300">
          Enroll Now
          <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
          </svg>
        </a>
      </div>
    </div>

  
    <div class="rounded-lg overflow-hidden shadow-lg bg-white flex flex-col">
      <img src="images/secondary.avif" alt="Secondary" class="w-full h-60 object-cover">
      <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
          <h3 class="text-xl font-bold mb-2">Secondary </h3>
          <p class="text-gray-700 mb-4">Advanced curriculum with focus on critical thinking, science, math, and extracurriculars.</p>
        </div>
        <a href="#enroll" class="inline-flex items-center justify-center bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 px-4 rounded shadow transition duration-300">
          Enroll Now
          <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
          </svg>
        </a>
      </div>
    </div>


    <div class="rounded-lg overflow-hidden shadow-lg bg-white flex flex-col">
      <img src="images/highersecondary.avif" alt="Higher Secondary" class="w-full h-60 object-cover">
      <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
          <h3 class="text-xl font-bold mb-2">Higher Secondary</h3>
          <p class="text-gray-700 mb-4">Specialized courses for pre-university and vocational pathways to prepare students for global opportunities.</p>
        </div>
        <a href="#enroll" class="inline-flex items-center justify-center bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 px-4 rounded shadow transition duration-300">
          Enroll Now
          <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
          </svg>
        </a>
      </div>
    </div>

  </div>
</section>


<!-- Testimonials / Staff Messages -->
<section class="container mx-auto py-12 px-6 bg-gray-50">
  <h2 class="text-3xl font-bold mb-8 text-center">Guiding with Wisdom, Leading with Care</h2>

  <div class="grid md:grid-cols-3 gap-6">
    
  
    <div class="p-6 bg-white rounded-lg shadow text-center flex flex-col items-center">
      <img src="images/principal.jpg" alt="Principal" class="h-24 w-24 rounded-full mb-4 object-cover">
      <h3 class="font-semibold mb-2">Dr. Jeh Chowdhury</h3>
      <p class="text-gray-600 mb-1 font-medium">Principal</p>
      <p class="text-gray-700">"Our mission is to nurture young minds, encourage curiosity, and build leaders for tomorrow."</p>
    </div>

   
    <div class="p-6 bg-white rounded-lg shadow text-center flex flex-col items-center">
      <img src="images/viceprincipal.jpg" alt="Vice Principal" class="h-24 w-24 rounded-full mb-4 object-cover">
      <h3 class="font-semibold mb-2">Ms. Ruhena Hasan</h3>
      <p class="text-gray-600 mb-1 font-medium">Vice Principal</p>
      <p class="text-gray-700">"We focus on a supportive learning environment, ensuring every student achieves their potential."</p>
    </div>

    <div class="p-6 bg-white rounded-lg shadow text-center flex flex-col items-center">
      <img src="images/proctor.jpg" alt="Proctor" class="h-24 w-24 rounded-full mb-4 object-cover">
      <h3 class="font-semibold mb-2">Ms. Merry </h3>
      <p class="text-gray-600 mb-1 font-medium">Proctor</p>
      <p class="text-gray-700">"Guiding students through personal and academic challenges to help them grow confidently."</p>
    </div>

  </div>
</section>


<?php
include("../config/db.php");
?>

<!-- Our Pride / Highlights -->
<section class="container mx-auto py-12 px-6">
  <h2 class="text-3xl font-bold mb-8 text-center">
    Our Pride. Our Inspiration<br>
    Shining Bright with Passion, Power, and Purpose.
  </h2>
  <div class="grid md:grid-cols-3 gap-6">

    <?php
  
    $sql = "SELECT * FROM pride ORDER BY id ASC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          
            $imgPath = "../admin/uploadimage/" . $row['image']; 
            $title = htmlspecialchars($row['title']);
            $desc  = htmlspecialchars($row['description']);
            echo '
            <div class="rounded-lg overflow-hidden shadow-lg bg-white flex flex-col">
                <img src="'.$imgPath.'" class="w-full h-65 object-cover">
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <h3 class="text-xl font-bold mb-2">'.$title.'</h3>
                    <p class="text-gray-700 mb-2">'.$desc.'</p>
                </div>
            </div>
            ';
        }
    } else {
        echo '<p class="text-center col-span-3">No highlights found.</p>';
    }
    ?>

  </div>
</section>



<!-- Statistics -->
<section class="py-12 px-6" style="background: linear-gradient(90deg, #3b82f6, #60a5fa);">
  <div class="container mx-auto grid md:grid-cols-4 gap-6 text-center text-white">

    <div>
      <div class="flex items-center justify-center bg-blue-800 text-white w-24 h-24 mx-auto rounded-full mb-2 shadow-lg">
        <h3 class="text-3xl font-bold counter" data-target="100">0</h3>
      </div>
      <p class="mt-2 text-lg font-medium">Active Students</p>
    </div>

    <div>
      <div class="flex items-center justify-center bg-blue-800 text-white w-24 h-24 mx-auto rounded-full mb-2 shadow-lg">
        <h3 class="text-3xl font-bold counter" data-target="50">0</h3>
      </div>
      <p class="mt-2 text-lg font-medium">Faculty Courses</p>
    </div>

    <div>
      <div class="flex items-center justify-center bg-blue-800 text-white w-24 h-24 mx-auto rounded-full mb-2 shadow-lg">
        <h3 class="text-3xl font-bold counter" data-target="30">0</h3>
      </div>
      <p class="mt-2 text-lg font-medium">Best Professors</p>
    </div>

    <div>
      <div class="flex items-center justify-center bg-blue-800 text-white w-24 h-24 mx-auto rounded-full mb-2 shadow-lg">
        <h3 class="text-3xl font-bold counter" data-target="20">0</h3>
      </div>
      <p class="mt-2 text-lg font-medium">Awards Achieved</p>
    </div>

  </div>
</section>

<script>
  
  const counters = document.querySelectorAll('.counter');

  counters.forEach(counter => {
    const animateCounter = () => {
      const target = +counter.getAttribute('data-target');
      let count = 0;
      const increment = target / 100;
      const interval = setInterval(() => {
        count += increment;
        if (count >= target) {
          counter.textContent = target + '+';
          clearInterval(interval);
        } else {
          counter.textContent = Math.ceil(count) + '+';
        }
      }, 20);
    };
    animateCounter();
  });
</script>

</script>

  
  <?php include("../includes/footer.php"); ?>

</body>
</html>
