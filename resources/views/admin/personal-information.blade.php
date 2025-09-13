@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Personal Information</h1>

    <!-- Information Form -->
    <div class="bg-white border rounded-xl p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div>
                <label class="block text-gray-600 mb-1">Location :</label>
                <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter location">

                <label class="block text-gray-600 mt-4 mb-1">Phone Number :</label>
                <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter phone number">

                <label class="block text-gray-600 mt-4 mb-1">Email :</label>
                <input type="email" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter email">

                <label class="block text-gray-600 mt-4 mb-1">Profile Pic Link :</label>
                <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter profile pic link">
            </div>

            <!-- Right Column -->
            <div>
                <label class="block text-gray-600 mb-2">Socials Link:</label>
                <div class="space-y-3">
                    <div class="flex items-center space-x-2">
                        <i class="fa-brands fa-facebook text-xl text-gray-600"></i>
                        <input type="text" class="flex-1 border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Facebook link">
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-brands fa-instagram text-xl text-gray-600"></i>
                        <input type="text" class="flex-1 border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Instagram link">
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-brands fa-github text-xl text-gray-600"></i>
                        <input type="text" class="flex-1 border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="GitHub link">
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-brands fa-linkedin text-xl text-gray-600"></i>
                        <input type="text" class="flex-1 border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="LinkedIn link">
                    </div>
                </div>
            </div>
        </div>

        <label class="block text-gray-600 mt-6 mb-1">Short Description :</label>
        <textarea rows="3" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Write a short description"></textarea>
    </div>

    <!-- Services Offered -->
    <div class="bg-white border rounded-xl">
        <div class="flex justify-between items-center bg-gray-100 px-4 py-3 border-b rounded-t-xl">
            <h2 class="font-semibold">Services Offered</h2>
            <button id="openModalBtn" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                + Add Services
            </button>
        </div>

        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-2">Service Name</th>
                    <th class="px-4 py-2">Image</th>
                    <th class="px-4 py-2">Description</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td class="px-4 py-3">Web Developer</td>
                    <td class="px-4 py-3">
                        <i class="fa-solid fa-code text-2xl"></i>
                    </td>
                    <td class="px-4 py-3">
                        Lorem ipsum dolor sit amet, consectetur elit. Morbi varius ex nec tellus accumsan...
                    </td>
                    <td class="px-4 py-3 flex space-x-3">
                        <!-- Edit Button -->
                        <button id="openEditModalBtn" class="text-gray-600 hover:text-black">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <!-- Delete Button -->
                        <button class="text-gray-600 hover:text-red-600">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Service Modal -->
<div id="serviceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">
        <!-- Close Button -->
        <button id="closeModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Add New Service</h2>

        <form>
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Service Name</label>
                <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter service name">
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Image (URL or Upload)</label>
                <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300 mb-2" placeholder="Enter image URL">
                <input type="file" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Description</label>
                <textarea rows="3" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300" placeholder="Enter description"></textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" id="closeModalBtn2" class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-black text-white hover:bg-gray-800">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Service Modal -->
<div id="editServiceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">
        <!-- Close Button -->
        <button id="closeEditModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Edit Service</h2>

        <form>
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Service Name</label>
                <input type="text" value="Web Developer" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Image (URL or Upload)</label>
                <input type="text" value="<i class='fa-solid fa-code'></i>" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300 mb-2">
                <input type="file" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Description</label>
                <textarea rows="3" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">Lorem ipsum dolor sit amet, consectetur elit. Morbi varius ex nec tellus accumsan...</textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" id="closeEditModalBtn2" class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-black text-white hover:bg-gray-800">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Script -->
<script>
    const addModal = document.getElementById('serviceModal');
    const openAddModalBtn = document.getElementById('openModalBtn');
    const closeAddModalBtn = document.getElementById('closeModalBtn');
    const closeAddModalBtn2 = document.getElementById('closeModalBtn2');

    const editModal = document.getElementById('editServiceModal');
    const openEditModalBtn = document.getElementById('openEditModalBtn');
    const closeEditModalBtn = document.getElementById('closeEditModalBtn');
    const closeEditModalBtn2 = document.getElementById('closeEditModalBtn2');

    // Add Modal
    openAddModalBtn.addEventListener('click', () => addModal.classList.remove('hidden'));
    closeAddModalBtn.addEventListener('click', () => addModal.classList.add('hidden'));
    closeAddModalBtn2.addEventListener('click', () => addModal.classList.add('hidden'));

    // Edit Modal
    openEditModalBtn.addEventListener('click', () => editModal.classList.remove('hidden'));
    closeEditModalBtn.addEventListener('click', () => editModal.classList.add('hidden'));
    closeEditModalBtn2.addEventListener('click', () => editModal.classList.add('hidden'));

    // Close if clicked outside
    window.addEventListener('click', (e) => {
        if (e.target === addModal) addModal.classList.add('hidden');
        if (e.target === editModal) editModal.classList.add('hidden');
    });
</script>
@endsection