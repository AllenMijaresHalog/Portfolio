<!-- Testimonial Modal -->
<div id="testimonialModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
  <div class="bg-white rounded-lg shadow-lg p-6 max-w-sm w-full relative">
    <!-- Close Button -->
    <button id="closeModal" class="absolute top-2 right-2 text-gray-600 hover:text-gray-800">
      <i class="fa-solid fa-times"></i>
    </button>

    <!-- Title -->
    <h2 class="text-xl font-bold mb-4">Rate your experience</h2>

    <!-- Stars -->
    <div class="flex justify-center mb-4 text-2xl text-gray-800" id="starRating">
      <i class="fa-solid fa-star cursor-pointer" data-rating="1"></i>
      <i class="fa-solid fa-star cursor-pointer" data-rating="2"></i>
      <i class="fa-solid fa-star cursor-pointer" data-rating="3"></i>
      <i class="fa-solid fa-star cursor-pointer" data-rating="4"></i>
      <i class="fa-solid fa-star cursor-pointer" data-rating="5"></i>
    </div>

    <!-- Name Input -->
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
      <input type="text" id="testimonialName" class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
    </div>

    <!-- Comments Textarea -->
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-1">Comments</label>
      <textarea id="testimonialComment" class="w-full border border-gray-300 rounded-md p-2 h-24 focus:outline-none focus:ring-2 focus:ring-gray-500"></textarea>
    </div>

    <!-- Submit Button -->
    <button id="submitTestimonial" class="w-full bg-emerald-400 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400">
      Submit
    </button>
  </div>
</div>

<!-- CV Download Modal -->
<div id="cvModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
  <div class="bg-white rounded-lg shadow-lg p-6 max-w-sm w-full relative">
    <button id="closeCvModal" class="absolute top-2 right-2 text-gray-600 hover:text-gray-800">
      <i class="fa-solid fa-times"></i>
    </button>
    <h2 class="text-xl font-bold mb-4">Download CV</h2>
    <p class="text-gray-600 mb-4">To access my CV, please send a request. Kindly provide your name, email, and purpose of request.</p>
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
      <input type="text" id="cvName" class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
    </div>
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
      <input type="email" id="cvEmail" class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
    </div>
    <div class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-1">Purpose of request</label>
      <textarea id="cvPurpose" class="w-full border border-gray-300 rounded-md p-2 h-24 focus:outline-none focus:ring-2 focus:ring-gray-500"></textarea>
    </div>
    <button id="submitCvRequest" class="w-full bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400">
      Submit Request
    </button>
  </div>
</div>