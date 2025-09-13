<!-- Main Content Section -->
<section class="max-w-5xl mx-auto mt-12 bg-gray-700 rounded-2xl shadow-md p-6 relative">
  

 <!-- Navbar -->
<nav class="mb-6">
  <ul class="flex justify-center gap-12 text-base font-medium border-b border-emerald-400 pb-3">
    <li class="tab-link text-emerald-400 font-[Poppins] font-bold border-b-2 border-emerald-400 -mb-[1px] pb-2 cursor-pointer" data-tab="home">Home</li>
    <li class="tab-link text-white font-bold font-[Poppins] cursor-pointer pb-2" data-tab="about">About</li>
    <li class="tab-link text-white font-bold font-[Poppins] cursor-pointer pb-2" data-tab="project">Project</li>
    <li class="tab-link text-white font-bold font-[Poppins] cursor-pointer pb-2" data-tab="contact">Contact</li>
  </ul>
</nav>



  <!-- Tab Contents -->
  <div id="tab-contents" class="space-y-10">
    <!-- Home Tab (default visible) -->
    <div id="home" class="tab-content">
      <!-- About text -->
      <div class="text-white  leading-relaxed mt-8">
        <p>
          Nam fringilla ac elit sed mollis. Suspendisse dapibus eget lacus vel congue. Nunc maximus mi diam.
          Maecenas et odio egestas, ultrices elit et, sagittis massa. Sed fermentum volutpat turpis eu scelerisque.
          Suspendisse nisi dui, congue vel luctus nec, tempor sed risus. Nunc nec urna velit. Vestibulum eu hendrerit ex.
          Aenean dignissim felis id suscipit rhoncus.
        </p>
        <p class="mt-4">
          Sed finibus metus sed euismod egestas. Morbi sit amet dictum lectus. Integer viverra sodales aliquet.
          Aenean vestibulum quam nec justo bibendum, ut pharetra dui tempus. Fusce et arcu scelerisque, pretium arcu aliquet,
          imperdiet neque.
        </p>
      </div>

      <!-- My Services -->
      <section>
        <h2 class="text-lg font-semibold text-white mb-8 mt-8">My Services</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
          <!-- Service 1 -->
          <article class="rounded-lg bg-slate-200 p-4">
            <div class="flex items-start gap-3">
              <div class="w-12 h-12 rounded-md bg-white grid place-items-center shadow">
                <i class="fa-solid fa-code"></i>
              </div>
              <div>
                <h3 class="  font-semibold">WEB DEVELOPMENT</h3>
                <p class="mt-1  text-sm text-slate-600">Lorem ipsum dolor sit amet, consectetur adipiscing elit.jhdshbshdbdfbghj rhg hg jfd gjd hvsdfhbs jg sf f uhbguwrbaiwrbjsbjbsfgbretewbdsbjndkv n f. safj</p>
              </div>
            </div>
          </article>

          <!-- Service 2 -->
          <article class="rounded-lg bg-slate-200 p-4 h-28"></article>

          <!-- Service 3 -->
          <article class="rounded-lg bg-slate-200 p-4 h-28"></article>

          <!-- Service 4 -->
          <article class="rounded-lg bg-slate-200 p-4 h-28"></article>
        </div>
      </section>

      <!-- Testimonials -->
      <section>
        <div class="flex items-center justify-between mb-8 mt-8">
          <h2 class="text-lg text-white font-semibold">Testimonials</h2>
          <button id="addTestimonialBtn" class="rounded-md bg-emerald-400 px-4 py-2 text-white hover:bg-slate-700">
            + Add Testimonials
          </button>
        </div>

        <!-- Horizontal scroll container -->
        <div class="flex gap-4 overflow-x-auto snap-x snap-mandatory pb-4 scrollbar-thin scrollbar-thumb-gray-400 scrollbar-track-gray-200">
          <!-- Testimonial 1 -->
          <div class="min-w-[250px] snap-start rounded-lg bg-slate-100 p-4 shadow shrink-0">
            <div class="font-semibold">Allen Halog</div>
            <div class="text-amber-400 mt-1">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i>
            </div>
            <p class="mt-2 text-sm text-slate-600">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit.
            </p>
          </div>

          <!-- Testimonial 2 -->
          <div class="min-w-[250px] snap-start rounded-lg bg-slate-100 p-4 shadow shrink-0">
            <div class="font-semibold">Jane Doe</div>
            <div class="text-amber-400 mt-1">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-regular fa-star"></i>
            </div>
            <p class="mt-2 text-sm text-slate-600">
              Great experience working together!
            </p>
          </div>

          <!-- Testimonial 3 -->
          <div class="min-w-[250px] snap-start rounded-lg bg-slate-100 p-4 shadow shrink-0">
            <div class="font-semibold">John Smith</div>
            <div class="text-amber-400 mt-1">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
              <i class="fa-regular fa-star"></i>
            </div>
            <p class="mt-2 text-sm text-slate-600">
              Very professional and skilled.
            </p>
          </div>

          <!-- Add more testimonials here -->
          <div class="min-w-[250px] snap-start rounded-lg bg-slate-100 p-4 shadow shrink-0">
            <div class="font-semibold">John Smith</div>
            <div class="text-amber-400 mt-1">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              <i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
              <i class="fa-regular fa-star"></i>
            </div>
            <p class="mt-2 text-sm text-slate-600">
              Very professional and skilled.
            </p>
          </div>
        </div>
      </section>
    </div>

    <!-- About Tab (hidden by default, styled like the image) -->
    <div id="about" class="tab-content hidden space-y-8">
      <!-- Skills Section -->
      <section>
        <h2 class="text-lg font-semibold text-white mb-4">Skills</h2>
        <div class="space-y-6">
          <!-- Front-End -->
          <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-1 h-full bg-emerald-400"></div>
            <div class="absolute left-[-4px] top-1 w-3 h-3 bg-emerald-400 rounded-full"></div>
            <h3 class="font-bold text-white uppercase">Front-End Development</h3>
            <div class="flex items-center gap-2 mt-2">
              <i class="fa-brands fa-html5 text-orange-500"></i>
              <i class="fa-brands fa-css3-alt text-emerald-400"></i>
              <i class="fa-brands fa-js text-yellow-500"></i>
            </div>
            <p class="mt-1 text-sm text-white">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat. Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a hendrerit accumsan.
            </p>
          </div>

          <!-- Back-End -->
          <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-1 h-full bg-emerald-400"></div>
            <div class="absolute left-[-4px] top-1 w-3 h-3 bg-emerald-400 rounded-full"></div>
            <h3 class="font-bold text-white  uppercase">Back-End Development</h3>
            <div class="flex items-center gap-2 mt-2">
              <i class="fa-brands fa-html5 text-orange-500"></i>
              <i class="fa-brands fa-css3-alt text-emerald-400"></i>
              <i class="fa-brands fa-js text-yellow-500"></i>
            </div>
            <p class="mt-1 text-sm text-white">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat. Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a hendrerit accumsan.
            </p>
          </div>
        </div>
      </section>

      <!-- Education Section -->
      <section>
        <h2 class="text-lg font-semibold text-white mb-4">Education</h2>
        <div class="space-y-6">
          <!-- Education Item 1 -->
          <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-1 h-full bg-emerald-400"></div>
            <div class="absolute left-[-4px] top-1 w-3 h-3 bg-emerald-400 rounded-full"></div>
            <h3 class="font-bold text-white">Salapingao National High School</h3>
            <p class="text-sm text-white">2007 - 2008</p>
            <p class="mt-1 text-sm text-white">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat. Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a hendrerit accumsan.
            </p>
          </div>

          <!-- Education Item 2 -->
          <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-1 h-full bg-emerald-400"></div>
            <div class="absolute left-[-4px] top-1 w-3 h-3 bg-emerald-400 rounded-full"></div>
            <h3 class="font-bold text-white">Universidad De Dagupan</h3>
            <p class="text-sm text-white">2007 - 2008</p>
            <p class="mt-1 text-sm text-white">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat. Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a hendrerit accumsan.
            </p>
          </div>
        </div>
      </section>

      <!-- Experience Section -->
      <section>
        <h2 class="text-lg font-semibold text-white mb-4">Experience</h2>
        <div class="space-y-6">
          <!-- Experience Item -->
          <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-1 h-full bg-emerald-400"></div>
            <div class="absolute left-[-4px] top-1 w-3 h-3 bg-emerald-400 rounded-full"></div>
            <h3 class="font-bold text-white">On the Job Training</h3>
            <p class="text-sm text-white">February 14, 2025 - June 15, 2025</p>
            <p class="mt-1 text-sm text-white">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat. Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a hendrerit accumsan.
            </p>
          </div>
        </div>
      </section>

      <!-- Certificates Section -->
      <section>
        <h2 class="text-lg text-white font-semibold mb-4">Certificates</h2>
        <div class="space-y-6">
          <!-- Certificate Item -->
          <div class="relative pl-6">
            <div class="absolute left-0 top-1 w-1 h-full bg-emerald-400"></div>
            <div class="absolute left-[-4px] top-1 w-3 h-3 bg-emerald-400 rounded-full"></div>
            <h3 class="font-bold text-white">Netacad Rider</h3>
            <p class="text-sm text-white">March 14, 2025</p>
            <p class="mt-1 text-sm text-white">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat. Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a hendrerit accumsan.
            </p>
          </div>
        </div>
      </section>
    </div>

   <!-- Project Tab -->
<div id="project" class="tab-content hidden space-y-8">
  <!-- Featured Project -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
    <!-- Project Image -->
    <img src="images/RCC.png" alt="RCC SYSTEM IMAGE" class="w-full h-64 object-cover rounded-lg shadow">

    <!-- Project Content -->
    <div class="flex flex-col justify-center">
      <h2 class="text-xl text-white font-semibold mb-2">Transpo System</h2>
      <p class="text-sm text-white mb-4 line-clamp-4">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat.
        Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a hendrerit
        accumsan. Curabitur placerat neque vitae vestibulum suscipit. Fusce egestas arcu sed leo
        sollicitudin, at congue mauris ultrices.
      </p>
      <!-- Buttons -->
      <div class="flex gap-4">
        <button class="bg-emerald-400 text-white px-5 py-2 rounded-full hover:bg-gray-700">
          View Demo
        </button>
        <button class="bg-emerald-400 text-white px-5 py-2 rounded-full hover:bg-gray-700">
          View Code
        </button>
      </div>
    </div>
  </div>

  <!-- Category Filter -->
  <div class="flex gap-3 flex-wrap items-center">
    <button class="px-4 py-1 border rounded-full bg-black text-white">All</button>
    <button class="px-4 py-1 border rounded-full text-white hover:bg-gray-200">Mobile App</button>
    <button class="px-4 py-1 border rounded-full text-white hover:bg-gray-200">Website</button>
    <button class="px-4 py-1 border rounded-full text-white hover:bg-gray-200">Topology</button>
  </div>

<!-- Project Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
  
  <!-- Card -->
  <div class="border rounded-lg shadow hover:shadow-lg overflow-hidden flex flex-col">
    <!-- Image with Hover Overlay -->
    <div class="relative h-40 w-full group">
      <img src="images/RCC.png" alt="Project Image" class="h-full w-full object-cover">
      
      <!-- Hover Overlay -->
      <div class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center 
                  opacity-0 group-hover:opacity-100 transition duration-300">
        <div class="flex gap-6">
          <!-- Eye Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" 
               fill="none" viewBox="0 0 24 24" 
               stroke="currentColor" class="w-10 h-10 text-white cursor-pointer hover:scale-110 transition">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
          <!-- Code Icon -->
          <span class="text-white text-2xl font-bold cursor-pointer hover:scale-110 transition">&lt;/&gt;</span>
        </div>
      </div>
    </div>

    <!-- Card Content -->
    <div class="p-4 relative">
      <!-- Project Title -->
      <h3 class="font-semibold text-white text-sm">RCC System</h3>
      
      <!-- Three Dots Button -->
      <button class="absolute top-2 right-2 text-white hover:text-black text-3xl font-bold"
              onclick="showDescription(this)">
        ...
      </button>

      <!-- Tech Tags -->
      <div class="flex gap-2 mt-2 flex-wrap">
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">Laravel</span>
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">PHP</span>
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">HTML</span>
      </div>

      <!-- Hidden Description -->
      <p class="text-sm text-gray-600 mt-3 hidden text-white transition-opacity duration-500">
        This is a project description that explains more about the system, features, and what was built.
      </p>
    </div>
  </div>

  <!-- Card -->
  <div class="border rounded-lg shadow hover:shadow-lg overflow-hidden flex flex-col">
    <!-- Image with Hover Overlay -->
    <div class="relative h-40 w-full group">
      <img src="images/RCC.png" alt="Project Image" class="h-full w-full object-cover">
      
      <!-- Hover Overlay -->
      <div class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center 
                  opacity-0 group-hover:opacity-100 transition duration-300">
        <div class="flex gap-6">
          <!-- Eye Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" 
               fill="none" viewBox="0 0 24 24" 
               stroke="currentColor" class="w-10 h-10 text-white cursor-pointer hover:scale-110 transition">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
          <!-- Code Icon -->
          <span class="text-white text-2xl font-bold cursor-pointer hover:scale-110 transition">&lt;/&gt;</span>
        </div>
      </div>
    </div>

    <!-- Card Content -->
    <div class="p-4 relative">
      <!-- Project Title -->
      <h3 class="font-semibold text-white text-sm">RCC System</h3>
      
      <!-- Three Dots Button -->
      <button class="absolute top-2 right-2 text-white hover:text-black text-3xl font-bold"
              onclick="showDescription(this)">
        ...
      </button>

      <!-- Tech Tags -->
      <div class="flex gap-2 mt-2 flex-wrap">
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">Laravel</span>
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">PHP</span>
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">HTML</span>
      </div>

      <!-- Hidden Description -->
      <p class="text-sm text-gray-600 mt-3 hidden transition-opacity duration-500">
        This is a project description that explains more about the system, features, and what was built.
      </p>
    </div>
  </div>

  <!-- Card -->
  <div class="border rounded-lg shadow hover:shadow-lg overflow-hidden flex flex-col">
    <!-- Image with Hover Overlay -->
    <div class="relative h-40 w-full group">
      <img src="images/RCC.png" alt="Project Image" class="h-full w-full object-cover">
      
      <!-- Hover Overlay -->
      <div class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center 
                  opacity-0 group-hover:opacity-100 transition duration-300">
        <div class="flex gap-6">
          <!-- Eye Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" 
               fill="none" viewBox="0 0 24 24" 
               stroke="currentColor" class="w-10 h-10 text-white cursor-pointer hover:scale-110 transition">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
          <!-- Code Icon -->
          <span class="text-white text-2xl font-bold cursor-pointer hover:scale-110 transition">&lt;/&gt;</span>
        </div>
      </div>
    </div>

    <!-- Card Content -->
    <div class="p-4 relative">
      <!-- Project Title -->
      <h3 class="font-semibold text-white text-sm">RCC System</h3>
      
      <!-- Three Dots Button -->
      <button class="absolute top-2 right-2 text-white hover:text-black text-3xl font-bold"
              onclick="showDescription(this)">
        ...
      </button>

      <!-- Tech Tags -->
      <div class="flex gap-2 mt-2 flex-wrap">
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">Laravel</span>
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">PHP</span>
        <span class="bg-gray-800 text-white text-xs px-2 py-1 rounded-full">HTML</span>
      </div>

      <!-- Hidden Description -->
      <p class="text-sm text-white mt-3 hidden transition-opacity duration-500">
        This is a project description that explains more about the system, features, and what was built.
      </p>
    </div>
  </div>
</div>

<!-- JS -->
<script>
  function showDescription(button) {
    const card = button.closest('.border'); 
    const description = card.querySelector('p'); 

    button.classList.add('hidden');           
    description.classList.remove('hidden');   
  }
</script>
  </div>
</div>
    <!-- Contact Tab (placeholder, hidden) -->
<div id="contact" class="tab-content hidden">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 border rounded-lg">
    
    <!-- Left Side -->
    <div>
      <h2 class="text-2xl text-white font-bold mb-4">Let’s Work Together!</h2>
      <p class="text-white leading-relaxed">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris rutrum porta feugiat.
        Proin ut lectus feugiat, posuere nunc finibus, imperdiet dui. Praesent gravida nunc a
        hendrerit accumsan. Curabitur placerat neque vitae vestibulum suscipit. Fusce egestas arcu
        sed leo sollicitudin, at congue mauris ultrices.
      </p>
    </div>

    <!-- Right Side (Form) -->
    <form class="space-y-4">
      <!-- Name -->
      <input type="text" placeholder="Name"
             class="w-full border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-gray-400">

      <!-- Email -->
      <input type="email" placeholder="Email"
             class="w-full border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-gray-400">

      <!-- Subject Dropdown -->
      <select class="w-full border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-gray-400">
        <option value="">Subject</option>
        <option value="project">New Project</option>
        <option value="collaboration">Collaboration</option>
        <option value="hiring">Hiring</option>
        <option value="other">Other</option>
      </select>

      <!-- Message -->
      <textarea rows="7" placeholder="Message here"
                class="w-full border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-gray-400"></textarea>

      <!-- Submit Button -->
      <button type="submit"
              class="w-full bg-emerald-400 text-white font-semibold py-2 rounded-full hover:bg-gray-700 transition">
        Submit
      </button>
    </form>
  </div>
</div>
  </div>
</section>