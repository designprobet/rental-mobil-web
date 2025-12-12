/**
 * SOVEREIGN CAR RENTAL - Enhanced Driver Selection Component
 * JavaScript untuk menampilkan pilihan supir di halaman booking
 */

class DriverSelector {
    constructor() {
        this.selectedDriver = null;
        this.availableDrivers = [];
        this.init();
    }

    init() {
        // Listen to date changes
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');
        const layananSelect = document.getElementById('layanan');

        if (layananSelect) {
            layananSelect.addEventListener('change', (e) => {
                const driverSection = document.getElementById('driver-selection-section');
                if (e.target.value === 'driver' && driverSection) {
                    driverSection.style.display = 'block';
                    this.loadAvailableDrivers();
                } else if (driverSection) {
                    driverSection.style.display = 'none';
                }
            });
        }

        if (tanggalMulai && tanggalSelesai) {
            tanggalMulai.addEventListener('change', () => this.loadAvailableDrivers());
            tanggalSelesai.addEventListener('change', () => this.loadAvailableDrivers());
        }
    }

    async loadAvailableDrivers() {
        const tanggalMulai = document.getElementById('tanggal_mulai')?.value;
        const tanggalSelesai = document.getElementById('tanggal_selesai')?.value;
        const layanan = document.getElementById('layanan')?.value;

        if (!tanggalMulai || !tanggalSelesai || layanan !== 'driver') {
            return;
        }

        const container = document.getElementById('driver-list-container');
        if (!container) return;

        // Show loading
        container.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Mencari supir yang tersedia...</p>
            </div>
        `;

        try {
            const response = await fetch(
                `chauffeur_handler.php?action=get_available_drivers&tanggal_mulai=${tanggalMulai}&tanggal_selesai=${tanggalSelesai}`
            );
            const data = await response.json();

            if (data.success && data.drivers.length > 0) {
                this.availableDrivers = data.drivers;
                this.renderDrivers(data.drivers);
            } else {
                container.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Tidak ada supir tersedia</strong><br>
                        Mohon pilih tanggal lain atau booking tanpa supir.
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error loading drivers:', error);
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-x-circle me-2"></i>
                    Gagal memuat data supir. Silakan coba lagi.
                </div>
            `;
        }
    }

    renderDrivers(drivers) {
        const container = document.getElementById('driver-list-container');
        if (!container) return;

        let html = '<div class="row g-3">';
        
        drivers.forEach(driver => {
            const badge = driver.experience_badge;
            const ratingStars = this.generateStars(driver.avg_rating);
            
            html += `
                <div class="col-md-6">
                    <div class="driver-card ${this.selectedDriver === driver.id ? 'selected' : ''}" 
                         data-driver-id="${driver.id}"
                         onclick="driverSelector.selectDriver(${driver.id})">
                        <div class="driver-card-inner">
                            <div class="driver-photo-wrapper">
                                ${driver.foto ? 
                                    `<img src="uploads/karyawan/${driver.foto}" 
                                          class="driver-photo" 
                                          alt="${driver.nama}"
                                          onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iNDAiIGN5PSI0MCIgcj0iNDAiIGZpbGw9IiNlMGUwZTAiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE2IiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+Tm88L3RleHQ+PC9zdmc+'">` :
                                    `<div class="driver-photo driver-photo-placeholder">
                                        <i class="bi bi-person-circle"></i>
                                    </div>`
                                }
                            </div>
                            <div class="driver-info">
                                <h6 class="driver-name">${driver.nama}</h6>
                                <div class="driver-badge ${badge.class}">
                                    ${badge.icon} ${badge.label}
                                </div>
                                <div class="driver-stats">
                                    <div class="stat-item">
                                        <i class="bi bi-calendar-check"></i>
                                        <span>${driver.pengalaman_tahun} Tahun</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="bi bi-car-front"></i>
                                        <span>${driver.total_trips} Trips</span>
                                    </div>
                                </div>
                                ${driver.avg_rating > 0 ? `
                                    <div class="driver-rating">
                                        ${ratingStars}
                                        <span class="rating-value">${driver.avg_rating}</span>
                                    </div>
                                ` : ''}
                            </div>
                            <div class="driver-check">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        container.innerHTML = html;
    }

    generateStars(rating) {
        let stars = '';
        const fullStars = Math.floor(rating);
        const hasHalfStar = rating % 1 >= 0.5;
        
        for (let i = 0; i < 5; i++) {
            if (i < fullStars) {
                stars += '<i class="bi bi-star-fill"></i>';
            } else if (i === fullStars && hasHalfStar) {
                stars += '<i class="bi bi-star-half"></i>';
            } else {
                stars += '<i class="bi bi-star"></i>';
            }
        }
        
        return stars;
    }

    selectDriver(driverId) {
        this.selectedDriver = driverId;
        
        // Update UI
        document.querySelectorAll('.driver-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        const selectedCard = document.querySelector(`.driver-card[data-driver-id="${driverId}"]`);
        if (selectedCard) {
            selectedCard.classList.add('selected');
        }
        
        // Update hidden input
        const driverInput = document.getElementById('supir_id');
        if (driverInput) {
            driverInput.value = driverId;
        }
        
        // Show confirmation
        this.showDriverConfirmation(driverId);
    }

    showDriverConfirmation(driverId) {
        const driver = this.availableDrivers.find(d => d.id === driverId);
        if (!driver) return;

        const confirmationDiv = document.getElementById('driver-confirmation');
        if (confirmationDiv) {
            confirmationDiv.innerHTML = `
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <strong>Supir Dipilih:</strong> ${driver.nama}
                    <span class="badge bg-light text-dark ms-2">
                        ${driver.experience_badge.icon} ${driver.experience_badge.label}
                    </span>
                </div>
            `;
            confirmationDiv.style.display = 'block';
        }
    }
}

// Initialize driver selector
let driverSelector;
document.addEventListener('DOMContentLoaded', function() {
    driverSelector = new DriverSelector();
});