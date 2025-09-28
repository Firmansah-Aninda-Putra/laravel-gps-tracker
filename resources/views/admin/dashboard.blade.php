<!-- File: resources/views/admin/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard</title>
    
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        #map {
            height: 400px;
            width: 100%;
            margin-bottom: 15px;
        }
        .header {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .dashboard-container {
            padding: 0 20px 20px;
        }
        .status-card {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Dashboard Admin: {{ $admin->name }}</h2>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <div class="dashboard-container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="status-card">
                    <h4>Status GPS</h4>
                    <form id="gps-form" method="POST" action="{{ route('admin.update-gps') }}">
                        @csrf
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="gps_active" name="gps_active" {{ $admin->gps_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="gps_active">
                                {{ $admin->gps_active ? 'GPS Aktif' : 'GPS Tidak Aktif' }}
                            </label>
                        </div>
                        
                        <input type="hidden" id="latitude" name="latitude" value="{{ $admin->latitude }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ $admin->longitude }}">
                        
                        <div class="mb-3">
                            <p id="location-status">
                                @if($admin->latitude && $admin->longitude)
                                    Lokasi Anda saat ini: {{ $admin->latitude }}, {{ $admin->longitude }}
                                @else
                                    Lokasi belum terdeteksi
                                @endif
                            </p>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Simpan Status</button>
                    </form>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="status-card">
                    <h4>Informasi Akun</h4>
                    <p><strong>Username:</strong> {{ $admin->username }}</p>
                    <p><strong>Status GPS:</strong> {{ $admin->gps_active ? 'Aktif' : 'Non-aktif' }}</p>
                    <p><strong>Terakhir Diperbarui:</strong> {{ $admin->last_updated ? $admin->last_updated->diffForHumans() : 'Belum pernah' }}</p>
                </div>
            </div>
        </div>
        
        <div id="map"></div>
        <p class="text-muted">Peta menunjukkan lokasi Anda saat ini jika GPS diaktifkan.</p>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi peta
        const map = L.map('map').setView([-7.6298, 111.5246], 13); // Default ke Madiun
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Marker untuk posisi
        let marker;
        
        // Toggle status text saat checkbox diubah
        document.getElementById('gps_active').addEventListener('change', function() {
            const label = document.querySelector('label[for="gps_active"]');
            label.textContent = this.checked ? 'GPS Aktif' : 'GPS Tidak Aktif';
            
            if (this.checked) {
                getCurrentLocation();
            }
        });
        
        // Dapatkan lokasi saat ini jika GPS aktif
        if (document.getElementById('gps_active').checked) {
            getCurrentLocation();
        } else {
            // Jika sudah ada koordinat sebelumnya, tampilkan di peta
            const lat = {{ $admin->latitude ?? 'null' }};
            const lng = {{ $admin->longitude ?? 'null' }};
            
            if (lat !== null && lng !== null) {
                displayLocation(lat, lng);
            }
        }
        
        // Fungsi untuk mendapatkan lokasi saat ini
        function getCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    position => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lng;
                        document.getElementById('location-status').textContent = `Lokasi Anda saat ini: ${lat}, ${lng}`;
                        
                        displayLocation(lat, lng);
                    },
                    error => {
                        console.error("Error getting location: ", error);
                        document.getElementById('location-status').textContent = "Gagal mendapatkan lokasi: " + error.message;
                    }
                );
            } else {
                document.getElementById('location-status').textContent = "Geolocation tidak didukung oleh browser ini.";
            }
        }
        
        // Fungsi untuk menampilkan lokasi di peta
        function displayLocation(lat, lng) {
            if (marker) {
                map.removeLayer(marker);
            }
            
            map.setView([lat, lng], 15);
            marker = L.marker([lat, lng]).addTo(map)
                .bindPopup('Lokasi Anda saat ini')
                .openPopup();
        }
    </script>
</body>
</html>