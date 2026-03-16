// ========================================
// Global JavaScript for CarePlus Hospital
// Includes doctor data, hospital data, and filter functions
// ========================================

// ----- Doctor Data (for Doctors page & appointment dropdown) -----
const doctors = [
    { name: "Dr. John Smith", specialization: "Cardiology", experience: 15, fee: 500 },
    { name: "Dr. Sarah Johnson", specialization: "Neurology", experience: 12, fee: 600 },
    { name: "Dr. Michael Brown", specialization: "Orthopedics", experience: 20, fee: 550 },
    { name: "Dr. Emily Davis", specialization: "Pediatrics", experience: 10, fee: 400 },
    { name: "Dr. David Wilson", specialization: "Cardiology", experience: 18, fee: 650 },
    { name: "Dr. Lisa Anderson", specialization: "Dermatology", experience: 8, fee: 450 },
    { name: "Dr. Robert Martinez", specialization: "Neurology", experience: 14, fee: 620 },
    { name: "Dr. Jennifer Lee", specialization: "Orthopedics", experience: 9, fee: 500 }
];

// ----- Hospital Data (for Find Hospital page) -----
const hospitals = [
    { name: "CarePlus Main", location: "Downtown", specialty: "Multi-specialty", phone: "108", image: "https://via.placeholder.com/300x200?text=CarePlus" },
    { name: "City Medical Center", location: "Uptown", specialty: "Cardiology", phone: "109", image: "https://via.placeholder.com/300x200?text=City+Medical" },
    { name: "Green Valley Hospital", location: "Suburbs", specialty: "Pediatrics", phone: "110", image: "https://via.placeholder.com/300x200?text=Green+Valley" },
    { name: "Neurology Institute", location: "Downtown", specialty: "Neurology", phone: "111", image: "https://via.placeholder.com/300x200?text=Neuro+Institute" },
    { name: "Ortho Specialty", location: "Eastside", specialty: "Orthopedics", phone: "112", image: "https://via.placeholder.com/300x200?text=Ortho+Specialty" }
];

// ----- Render Doctor Cards (used on doctors.html) -----
function renderDoctors(filteredDoctors) {
    const container = document.getElementById('doctorCards');
    if (!container) return;
    container.innerHTML = '';
    filteredDoctors.forEach(doc => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-4';
        col.innerHTML = `
            <div class="card h-100 doctor-card">
                <div class="card-body">
                    <h5 class="card-title">${doc.name}</h5>
                    <p class="card-text"><i class="fas fa-stethoscope"></i> ${doc.specialization}</p>
                    <p class="card-text"><i class="fas fa-briefcase"></i> ${doc.experience} years exp.</p>
                    <p class="card-text"><i class="fas fa-rupee-sign"></i> ₹${doc.fee} consultation</p>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

// ----- Filter Doctors based on search inputs -----
function filterDoctors() {
    const nameInput = document.getElementById('searchName')?.value.toLowerCase() || '';
    const specInput = document.getElementById('searchSpecialization')?.value.toLowerCase() || '';
    const expInput = document.getElementById('searchExperience')?.value;

    const filtered = doctors.filter(doc => {
        const matchName = doc.name.toLowerCase().includes(nameInput);
        const matchSpec = doc.specialization.toLowerCase().includes(specInput);
        let matchExp = true;
        if (expInput) {
            matchExp = doc.experience >= parseInt(expInput);
        }
        return matchName && matchSpec && matchExp;
    });
    renderDoctors(filtered);
}

// ----- Render Hospital Cards (find-hospital.html) -----
function renderHospitals(filteredHospitals) {
    const container = document.getElementById('hospitalCards');
    if (!container) return;
    container.innerHTML = '';
    filteredHospitals.forEach(h => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-4';
        col.innerHTML = `
            <div class="card h-100">
                <img src="${h.image}" class="card-img-top" alt="${h.name}">
                <div class="card-body">
                    <h5 class="card-title">${h.name}</h5>
                    <p class="card-text"><i class="fas fa-map-marker-alt"></i> ${h.location}</p>
                    <p class="card-text"><i class="fas fa-stethoscope"></i> ${h.specialty}</p>
                    <p class="card-text"><i class="fas fa-phone-alt"></i> ${h.phone}</p>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

// ----- Filter Hospitals -----
function filterHospitals() {
    const nameInput = document.getElementById('hospitalName')?.value.toLowerCase() || '';
    const locInput = document.getElementById('hospitalLocation')?.value.toLowerCase() || '';
    const specInput = document.getElementById('hospitalSpecialty')?.value.toLowerCase() || '';

    const filtered = hospitals.filter(h => {
        return h.name.toLowerCase().includes(nameInput) &&
               h.location.toLowerCase().includes(locInput) &&
               h.specialty.toLowerCase().includes(specInput);
    });
    renderHospitals(filtered);
}

// ----- Populate Doctor Dropdown (book-appointment.html) -----
function populateDoctorDropdown() {
    const select = document.getElementById('doctorSelect');
    if (!select) return;
    doctors.forEach(doc => {
        const option = document.createElement('option');
        option.value = doc.name;
        option.textContent = `${doc.name} (${doc.specialization})`;
        select.appendChild(option);
    });
}

// ----- Initialize on page load -----
document.addEventListener('DOMContentLoaded', function() {
    // Doctors page
    if (document.getElementById('doctorCards')) {
        renderDoctors(doctors);
        // Attach filter listeners
        document.getElementById('searchName')?.addEventListener('input', filterDoctors);
        document.getElementById('searchSpecialization')?.addEventListener('input', filterDoctors);
        document.getElementById('searchExperience')?.addEventListener('input', filterDoctors);
    }

    // Find Hospital page
    if (document.getElementById('hospitalCards')) {
        renderHospitals(hospitals);
        document.getElementById('filterHospitalsBtn')?.addEventListener('click', filterHospitals);
    }

    // Book Appointment page
    populateDoctorDropdown();

    // Set min date for appointment date input to today
    const dateInput = document.getElementById('appointmentDate');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }
});