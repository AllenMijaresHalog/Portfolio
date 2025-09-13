
// Personal Information Add Modal and Edit Modal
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




    // Clients Add Modal and Edit Modal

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
