let localContainers = []; 

const api = axios.create({
    baseURL: 'http://127.0.0.1:8000/api',
    headers: { 
        'Accept': 'application/json',
        'Content-Type': 'application/json'
    }
});

async function fetchContainers() {
    try {
        const response = await api.get('/containers');
        localContainers = response.data.data; 
        updateUI();
    } catch (error) {
        console.error(error);
    }
}

function updateUI() {
    renderContainers(localContainers);
    calculateTotal(localContainers);
}

function calculateTotal(data) {
    const total = data.reduce((sum, item) => sum + parseFloat(item.weight_kg), 0);
    const element = document.getElementById('totalWeight');
    if (element) {
        element.innerHTML = `${total.toLocaleString()} <span class="text-lg font-normal text-gray-400">kg</span>`;
    }
}

function renderContainers(data) {
    const containerList = document.getElementById('containerList');
    if (!containerList) return;
    
    containerList.innerHTML = '';
    data.forEach((item, index) => {
        const isArchived = item.status === 'Archived';
        containerList.innerHTML += `
            <div class="glass-morphism p-5 rounded-2xl shadow-md border-t-4 ${isArchived ? 'border-gray-400 opacity-75' : 'border-indigo-500'} transition-all hover:shadow-xl">
                <div class="flex justify-between items-start mb-4">
                    <span class="text-xs font-bold uppercase tracking-widest text-indigo-500">${item.waste_type}</span>
                    <span class="px-3 py-1 text-[10px] font-bold rounded-full ${isArchived ? 'bg-gray-200 text-gray-600' : 'bg-green-100 text-green-700'}">
                        ${item.status}
                    </span>
                </div>
                <h3 class="text-xl font-black text-gray-800 mb-1">${item.container_id}</h3>
                <p class="text-2xl font-bold text-indigo-600 mb-4">${item.weight_kg} <span class="text-sm font-normal text-gray-400">kg</span></p>
                <div class="flex gap-2 border-t pt-4">
                    ${!isArchived ? `
                        <button onclick="archiveContainer('${item.container_id}', ${index})" class="flex-1 bg-amber-50 hover:bg-amber-100 text-amber-600 text-xs font-bold py-2 rounded-lg transition-colors">
                            Archive
                        </button>
                    ` : ''}
                    <button onclick="deleteContainer('${item.container_id}', ${index})" class="flex-1 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold py-2 rounded-lg transition-colors">
                        Hapus
                    </button>
                </div>
            </div>`;
    });
}

document.getElementById('containerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    document.querySelectorAll('[id^="err-"]').forEach(el => el.innerText = '');

    const newItem = {
        container_id: document.getElementById('container_id').value.toUpperCase(),
        waste_type: document.getElementById('waste_type').value,
        weight_kg: document.getElementById('weight_kg').value
    };

    try {
        const response = await api.post('/containers', newItem);
        localContainers.push(response.data.data);
        document.getElementById('containerForm').reset();
        updateUI(); 
    } catch (error) {
        if (error.response && error.response.status === 422) {
            const errors = error.response.data.errors;
            if (errors.container_id) document.getElementById('err-container_id').innerText = errors.container_id[0];
            if (errors.weight_kg) document.getElementById('err-weight_kg').innerText = errors.weight_kg[0];
        }
    }
});

async function archiveContainer(id, index) {
    try {
        await api.patch(`/containers/${id}`, { status: 'Archived' });
        localContainers[index].status = 'Archived';
        updateUI();
    } catch (error) {
        console.error(error);
    }
}

async function deleteContainer(id, index) {
    if (confirm(`Hapus ${id}?`)) {
        try {
            await api.delete(`/containers/${id}`);
            localContainers.splice(index, 1);
            updateUI();
        } catch (error) {
            console.error(error);
        }
    }
}

fetchContainers();