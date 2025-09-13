@extends('layouts.admin')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Clients</h1>

    <!-- Clients List -->
    <div class="bg-white border rounded-xl overflow-hidden">
        <!-- Header -->
        <div class="flex justify-between items-center bg-gray-100 px-4 py-3 border-b">
            <h2 class="font-semibold">List of Clients</h2>

            <div class="flex items-center space-x-3">
                <!-- Search -->
                <div class="relative">
                    <input type="text" placeholder="Search"
                        class="pl-8 pr-3 py-1 border rounded-lg focus:ring focus:ring-gray-300">
                    <i class="fa-solid fa-magnifying-glass absolute left-2 top-2 text-gray-500"></i>
                </div>
                <!-- Add Client -->
                <button id="openClientModalBtn" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                    + Add Client
                </button>
            </div>
        </div>

        <!-- Table -->
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-2">Project Name</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Start Date - Due Date</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Example Row -->
                <tr class="border-b">
                    <td class="px-4 py-3">Kalbo System</td>
                    <td class="px-4 py-3">
                        <span class="bg-black text-white px-3 py-1 rounded-full text-sm">Pending</span>
                    </td>
                    <td class="px-4 py-3">Aug 19, 2025 - Oct 21, 2025</td>
                    <td class="px-4 py-3 flex space-x-3">
                        <!-- View -->
                        <button class="text-gray-600 hover:text-black">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <!-- Edit -->
                        <button class="text-gray-600 hover:text-blue-600" id="openEditClientModalBtn">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <!-- Delete -->
                        <button class="text-gray-600 hover:text-red-600" id="openDeleteClientModalBtn">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Client Modal -->
<div id="clientModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">
        <!-- Close Button -->
        <button id="closeClientModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Add New Client</h2>

        <form>
            <!-- Project Name -->
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Project Name</label>
                <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300"
                    placeholder="Enter project name">
            </div>

            <!-- Status -->
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Status</label>
                <select class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
                    <option value="">Select status</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <!-- Start Date - Due Date -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 mb-1">Start Date</label>
                    <input type="date" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Due Date</label>
                    <input type="date" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-3">
                <button type="button" id="closeClientModalBtn2"
                    class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">Cancel</button>
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-black text-white hover:bg-gray-800">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Client Modal -->
<div id="editClientModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 relative">
        <button id="closeEditClientModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Edit Client</h2>

        <form>
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Project Name</label>
                <input type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300"
                    value="Kalbo System">
            </div>

            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Status</label>
                <select class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300">
                    <option value="Pending" selected>Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-600 mb-1">Start Date</label>
                    <input type="date" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300"
                        value="2025-08-19">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Due Date</label>
                    <input type="date" class="w-full border rounded-lg p-2 focus:ring focus:ring-gray-300"
                        value="2025-10-21">
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" id="closeEditClientModalBtn2"
                    class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">Cancel</button>
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteClientModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 relative text-center">
        <button id="closeDeleteClientModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-black">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <h2 class="text-lg font-semibold text-gray-800 mb-4">Delete Client</h2>
        <p class="text-gray-600 mb-6">Are you sure you want to delete <span class="font-semibold">Kalbo System</span>?</p>

        <div class="flex justify-center space-x-3">
            <button type="button" id="closeDeleteClientModalBtn2"
                class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">Cancel</button>
            <button type="button"
                class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">Delete</button>
        </div>
    </div>
</div>

<!-- Modal Script -->
<script>
    // Add Client
    const clientModal = document.getElementById('clientModal');
    document.getElementById('openClientModalBtn').addEventListener('click', () => clientModal.classList.remove('hidden'));
    document.getElementById('closeClientModalBtn').addEventListener('click', () => clientModal.classList.add('hidden'));
    document.getElementById('closeClientModalBtn2').addEventListener('click', () => clientModal.classList.add('hidden'));

    // Edit Client
    const editClientModal = document.getElementById('editClientModal');
    document.getElementById('openEditClientModalBtn').addEventListener('click', () => editClientModal.classList.remove('hidden'));
    document.getElementById('closeEditClientModalBtn').addEventListener('click', () => editClientModal.classList.add('hidden'));
    document.getElementById('closeEditClientModalBtn2').addEventListener('click', () => editClientModal.classList.add('hidden'));

    // Delete Client
    const deleteClientModal = document.getElementById('deleteClientModal');
    document.getElementById('openDeleteClientModalBtn').addEventListener('click', () => deleteClientModal.classList.remove('hidden'));
    document.getElementById('closeDeleteClientModalBtn').addEventListener('click', () => deleteClientModal.classList.add('hidden'));
    document.getElementById('closeDeleteClientModalBtn2').addEventListener('click', () => deleteClientModal.classList.add('hidden'));

    // Close modals if clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === clientModal) clientModal.classList.add('hidden');
        if (e.target === editClientModal) editClientModal.classList.add('hidden');
        if (e.target === deleteClientModal) deleteClientModal.classList.add('hidden');
    });
</script>
@endsection