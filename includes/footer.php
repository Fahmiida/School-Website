<footer class="bg-gray-200 py-12 px-6">
  <div class="container mx-auto grid md:grid-cols-3 gap-6">

    <!-- Column 1: Logo + Intro -->
    <div class="flex flex-col space-y-4">
      <div>
        <img src="images/wisdom tree school.png" alt="School Logo" class="w-32 h-auto">
      </div>
      <div>
        <p class="text-gray-800 font-semibold">
          WISDOM TREE SCHOOL is the 
          first Edexcel
          curriculum school
           in the region. 
          We have classes from Grade 1–12.
           Follows IGCSE and A-Level examinations.
        </p>
      </div>
    </div>

    <!-- Column 2: Contact Info -->
    <div>
      <h3 class="font-bold mb-2">Contact</h3>
      <p>Nayasarak, Sylhet-3100, Bangladesh</p>
      <p>Email: <a href="mailto:wisdomtreeedu@live.com" class="text-blue-700 hover:underline">wisdomtreeedu@live.com</a></p>
      <p>Phone: 01309 131086</p>
    </div>

    <!-- Column 3: Links + Map -->
    <div class="flex flex-col gap-4">
      <div>
        <h3 class="font-bold mb-2">Useful Links</h3>
        <ul class="space-y-1">
          <li><a href="#" class="text-gray-700 hover:text-blue-700">Admissions</a></li>
          <li><a href="#" class="text-gray-700 hover:text-blue-700">About Us</a></li>
          <li><a href="#" class="text-gray-700 hover:text-blue-700">Courses</a></li>
        </ul>
      </div>
      <div class="rounded-lg overflow-hidden">
        <img src="/schoolwebsite/public/images/sylhet-map.jpg" 
             alt="Sylhet Map" 
             class="w-full h-full object-cover rounded-lg">
      </div>
    </div>

  </div>

  <!-- Horizontal Line -->
  <hr class="my-6 border-gray-400">

  <!-- Bottom Copyright -->
  <div class="text-center text-gray-700">
    &copy; <?= date('Y'); ?> WISDOM TREE SCHOOL. All rights reserved.
  </div>
</footer>
