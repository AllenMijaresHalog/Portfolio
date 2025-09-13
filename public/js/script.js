
// Show More and Show Less
const toggleBtn = document.getElementById("toggleBtn");
  const contactInfo = document.getElementById("contactInfo");

  toggleBtn.addEventListener("click", () => {
    if (contactInfo.classList.contains("hidden")) {
      contactInfo.classList.remove("hidden");
      toggleBtn.textContent = "Show Less";
    } else {
      contactInfo.classList.add("hidden");
      toggleBtn.textContent = "Show More";
    }
  });
 

  // Tab Functionality
const tabLinks = document.querySelectorAll('.tab-link');
const tabContents = document.querySelectorAll('.tab-content');

tabLinks.forEach(link => {
  link.addEventListener('click', () => {
    // Remove active classes from all tabs
    tabLinks.forEach(l => {
      l.classList.remove('text-emerald-400', 'border-b-2', 'border-emerald-400', '-mb-[1px]');
      l.classList.add('text-white'); // reset back to white
    });

    // Add active to clicked
    link.classList.remove('text-white');
    link.classList.add('text-emerald-400', 'border-b-2', 'border-emerald-400', '-mb-[1px]');

    // Hide all contents
    tabContents.forEach(content => content.classList.add('hidden'));

    // Show selected
    document.getElementById(link.dataset.tab).classList.remove('hidden');
  });
});


  // Modal functionality
const addTestimonialBtn = document.getElementById('addTestimonialBtn');
const testimonialModal = document.getElementById('testimonialModal');
const closeModal = document.getElementById('closeModal');
const submitTestimonial = document.getElementById('submitTestimonial');
const starIcons = document.querySelectorAll('#starRating i');

let selectedRating = 0;

// Open modal
addTestimonialBtn.addEventListener('click', () => {
  testimonialModal.classList.remove('hidden');
  resetModal();
});

// Close modal
closeModal.addEventListener('click', () => {
  testimonialModal.classList.add('hidden');
});

// Close on backdrop click
testimonialModal.addEventListener('click', (e) => {
  if (e.target === testimonialModal) {
    testimonialModal.classList.add('hidden');
  }
});

// Star rating click
starIcons.forEach(star => {
  star.addEventListener('click', () => {
    selectedRating = parseInt(star.getAttribute('data-rating'));
    updateStars();
  });
});

function updateStars() {
  starIcons.forEach((star, index) => {
    if (index < selectedRating) {
      star.classList.add('text-amber-400');
      star.classList.remove('text-gray-800');
    } else {
      star.classList.remove('text-amber-400');
      star.classList.add('text-gray-800');
    }
  });
}

function resetModal() {
  selectedRating = 0;
  updateStars();
  document.getElementById('testimonialName').value = '';
  document.getElementById('testimonialComment').value = '';
}

// Submit (for now, just console log; you can extend to add to list dynamically)
submitTestimonial.addEventListener('click', () => {
  const name = document.getElementById('testimonialName').value;
  const comment = document.getElementById('testimonialComment').value;
  if (name && comment && selectedRating > 0) {
    console.log({ name, comment, rating: selectedRating });
    // Here you could dynamically add the testimonial to the list
    testimonialModal.classList.add('hidden');
  } else {
    alert('Please fill in all fields and select a rating.');
  }
});

// CV Modal
  document.getElementById('downloadCvBtn').addEventListener('click', () => {
    document.getElementById('cvModal').classList.remove('hidden');
  });
  document.getElementById('closeCvModal').addEventListener('click', () => {
    document.getElementById('cvModal').classList.add('hidden');
  });
  document.getElementById('submitCvRequest').addEventListener('click', () => {
    const name = document.getElementById('cvName').value;
    const email = document.getElementById('cvEmail').value;
    const purpose = document.getElementById('cvPurpose').value;
    console.log('CV Request:', { name, email, purpose });
    document.getElementById('cvModal').classList.add('hidden');
    document.getElementById('cvName').value = '';
    document.getElementById('cvEmail').value = '';
    document.getElementById('cvPurpose').value = '';
  });





  