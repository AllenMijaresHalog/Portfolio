@extends('layouts.admin')

@section('content')
<div class="p-6">
  <h1 class="text-2xl font-bold mb-6">Qualifications / Skills</h1>

  <!-- Skills List -->
  <div class="bg-white border rounded-xl overflow-hidden">
    <!-- Header -->
    <div class="flex justify-between items-center bg-gray-100 px-4 py-3 border-b">
      <h2 class="font-semibold">Skill Set</h2>
      <button id="openAddSkillModalBtn"
              class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
        + Add
      </button>
    </div>

    <!-- Table -->
    <table class="w-full text-left">
      <thead class="bg-gray-50 border-b">
        <tr>
          <th class="px-4 py-2">Name</th>
          <th class="px-4 py-2">Images</th>
          <th class="px-4 py-2">Description</th>
          <th class="px-4 py-2">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-b">
          <td class="px-4 py-3">Web Developer</td>
          <td class="px-4 py-3 flex space-x-2">
            <i class="fa-brands fa-html5 text-2xl text-orange-500"></i>
            <i class="fa-brands fa-css3-alt text-2xl text-blue-500"></i>
            <i class="fa-brands fa-js text-2xl text-yellow-500"></i>
          </td>
          <td class="px-4 py-3">
            Lorem ipsum dolor sit amet, consectetur elit. Morbi varius ex nec tellus accumsan, quis...
          </td>
          <td class="px-4 py-3 flex space-x-3">
            <button id="openEditSkillModalBtn" class="text-gray-600 hover:text-black">
              <i class="fa-solid fa-pen"></i>
            </button>
            <button id="openDeleteSkillModalBtn" class="text-gray-600 hover:text-red-600">
              <i class="fa-solid fa-trash"></i>
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Skill Modal -->
<div id="addSkillModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-lg rounded-xl shadow-lg p-6 relative">
    <button id="closeAddSkillModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
      <i class="fa-solid fa-xmark text-xl"></i>
    </button>

    <h2 class="text-xl font-bold mb-4">Add Skill</h2>

    <form>
      <label class="block text-gray-600 mb-1">Skill Name:</label>
      <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter skill name">

      <label class="block text-gray-600 mt-4 mb-1">Skill Images (Icons/Logos):</label>
      <input type="file" multiple class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">

      <label class="block text-gray-600 mt-4 mb-1">Description:</label>
      <textarea rows="3" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Write a short description"></textarea>

      <div class="flex justify-end mt-6 space-x-3">
        <button type="button" id="closeAddSkillModalBtn2" 
                class="px-4 py-2 border rounded-lg hover:bg-gray-100">Cancel</button>
        <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Skill Modal -->
<div id="editSkillModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-lg rounded-xl shadow-lg p-6 relative">
    <button id="closeEditSkillModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
      <i class="fa-solid fa-xmark text-xl"></i>
    </button>

    <h2 class="text-xl font-bold mb-4">Edit Skill</h2>

    <form>
      <label class="block text-gray-600 mb-1">Skill Name:</label>
      <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" value="Web Developer">

      <label class="block text-gray-600 mt-4 mb-1">Skill Images (Icons/Logos):</label>
      <input type="file" multiple class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">

      <label class="block text-gray-600 mt-4 mb-1">Description:</label>
      <textarea rows="3" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">Lorem ipsum dolor sit amet...</textarea>

      <div class="flex justify-end mt-6 space-x-3">
        <button type="button" id="closeEditSkillModalBtn2" 
                class="px-4 py-2 border rounded-lg hover:bg-gray-100">Cancel</button>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteSkillModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white w-full max-w-sm rounded-xl shadow-lg p-6 relative text-center">
    <button id="closeDeleteSkillModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
      <i class="fa-solid fa-xmark text-xl"></i>
    </button>

    <h2 class="text-lg font-semibold mb-4">Delete Skill</h2>
    <p class="text-gray-600 mb-6">Are you sure you want to delete <span class="font-semibold">Web Developer</span>?</p>

    <div class="flex justify-center space-x-3">
      <button type="button" id="closeDeleteSkillModalBtn2" 
              class="px-4 py-2 border rounded-lg hover:bg-gray-100">Cancel</button>
      <button type="button" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Delete</button>
    </div>
  </div>
</div>

<!-- Modal Script -->
<script>
  // Add Skill
  const addSkillModal = document.getElementById('addSkillModal');
  document.getElementById('openAddSkillModalBtn').addEventListener('click', () => addSkillModal.classList.remove('hidden'));
  document.getElementById('closeAddSkillModalBtn').addEventListener('click', () => addSkillModal.classList.add('hidden'));
  document.getElementById('closeAddSkillModalBtn2').addEventListener('click', () => addSkillModal.classList.add('hidden'));

  // Edit Skill
  const editSkillModal = document.getElementById('editSkillModal');
  document.getElementById('openEditSkillModalBtn').addEventListener('click', () => editSkillModal.classList.remove('hidden'));
  document.getElementById('closeEditSkillModalBtn').addEventListener('click', () => editSkillModal.classList.add('hidden'));
  document.getElementById('closeEditSkillModalBtn2').addEventListener('click', () => editSkillModal.classList.add('hidden'));

  // Delete Skill
  const deleteSkillModal = document.getElementById('deleteSkillModal');
  document.getElementById('openDeleteSkillModalBtn').addEventListener('click', () => deleteSkillModal.classList.remove('hidden'));
  document.getElementById('closeDeleteSkillModalBtn').addEventListener('click', () => deleteSkillModal.classList.add('hidden'));
  document.getElementById('closeDeleteSkillModalBtn2').addEventListener('click', () => deleteSkillModal.classList.add('hidden'));

  // Close modals if clicking outside
  window.addEventListener('click', (e) => {
    if (e.target === addSkillModal) addSkillModal.classList.add('hidden');
    if (e.target === editSkillModal) editSkillModal.classList.add('hidden');
    if (e.target === deleteSkillModal) deleteSkillModal.classList.add('hidden');
  });
</script>
@endsection