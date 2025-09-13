<!-- Profile Section -->
<section class="max-w-5xl mx-auto mt-6 bg-gray-700 rounded-2xl shadow-md p-6 relative">
  <!-- Show More/Less Button -->
  <button id="toggleBtn" class="absolute text-black font-[Poppins] font-bold top-1 bg-emerald-400 right-1 text-sm px-3 py-1  rounded-full hover:bg-green-300 hover:text-black">
    Show More
  </button>

  <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
    <!-- Avatar -->
    <img src="{{ asset('images/boy.png') }}"
         alt="Avatar"
         class="w-28 h-28 rounded-full object-cover shadow-md">

    <!-- Info -->
    <div class="flex-1 space-y-3">
      <h1 class="text-xl text-white font-bold">ALLEN M. HALOG</h1>
      <p class="text-white">I am a Developer</p>
      <button id="downloadCvBtn" class="bg-emerald-400 text-black px-5 py-2 rounded-full font-bold font-[Poppins] hover:text-black hover:bg-green-300">
        DOWNLOAD CV
      </button>
    </div>
  </div>

  <!-- Contact Info (hidden by default) -->
  <div id="contactInfo" class="hidden grid border-emerald-400 grid-cols-1 sm:grid-cols-2 gap-6 border-t mt-6 pt-6 text-sm text-gray-600">
    <!-- Location -->
    <div class="flex items-start gap-3">
      <i class="fa-solid fa-location-dot text-emerald-400 text-lg mt-1"></i>
      <div>
        <p class=" text-white font-semibold">Location</p>
        <p class="text-white">Alipang Rosario, La Union</p>
      </div>
    </div>

    <!-- Email -->
    <div class="flex items-start gap-2">
      <i class="fa-solid text-emerald-400 fa-envelope text-lg mt-1"></i>
      <div>
        <p class="text-white font-semibold">Email Address</p>
        <p class="text-white">allenmijareshalog@gmail.com</p>
      </div>
    </div>

    <!-- Phone -->
    <div class="flex items-start gap-2">
      <i class="fa-solid fa-phone text-emerald-400 text-lg mt-1"></i>
      <div>
        <p class=" text-white font-semibold">Phone Number</p>
        <p class="text-white">+639994550390</p>
      </div>
    </div>

    <!-- Socials -->
    <div class="flex items-start gap-3">
      <div>
        <p class="text-white font-semibold">Socials</p>
        <div class="flex gap-1 mt-1 text-lg">
          <a href="#"><i class="fa-brands text-emerald-400 fa-facebook"></i></a>
          <a href="#"><i class="fa-brands text-emerald-400 fa-instagram"></i></a>
          <a href="#"><i class="fa-brands text-emerald-400 fa-github"></i></a>
          <a href="#"><i class="fa-brands text-emerald-400 fa-linkedin"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>