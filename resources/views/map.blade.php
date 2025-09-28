<!-- File: resources/views/map.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tracking Ambulance</title>
    
    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        #map {
            height: 80vh;
            width: 100%;
        }
        .header {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ambulance-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Sistem Tracking Ambulance</h2>
        <a href="{{ route('admin.login') }}" class="btn btn-primary">Login Sebagai Admin</a>
    </div>

    <div id="map"></div>
    
    <div class="ambulance-info">
        <h4>Status Ambulance:</h4>
        <div id="ambulance-status">
            @if($admins->count() > 0)
                <ul>
                @foreach($admins as $admin)
                    <li>{{ $admin->name }} - Terakhir diperbarui: {{ $admin->last_updated ? $admin->last_updated->diffForHumans() : 'Tidak diketahui' }}</li>
                @endforeach
                </ul>
            @else
                <p>Tidak ada ambulance yang aktif saat ini.</p>
            @endif
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi peta di Madiun (sesuaikan koordinat sesuai lokasi)
        const centerLat = -7.6298;
        const centerLng = 111.5246;
        
        const map = L.map('map').setView([centerLat, centerLng], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Marker untuk ambulance
        let ambulanceMarkers = {}; // Mengubah dari const ke let untuk menghindari reassignment error
        
        // Icon ambulance
        const ambulanceIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/2785/2785544.png',
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            popupAnchor: [0, -16]
        });
        
        // Fungsi untuk memperbarui lokasi ambulance
        function updateAmbulanceLocations() {
            fetch('/api/ambulance-locations')
                .then(response => response.json())
                .then(data => {
                    // Hapus semua marker yang ada
                    Object.values(ambulanceMarkers).forEach(marker => map.removeLayer(marker));
                    ambulanceMarkers = {};
                    
                    // Tambahkan marker baru untuk setiap ambulance
                    data.forEach(ambulance => {
                        if (ambulance.latitude && ambulance.longitude) {
                            const marker = L.marker([ambulance.latitude, ambulance.longitude], {icon: ambulanceIcon})
                                .addTo(map)
                                .bindPopup(`<b>${ambulance.name}</b><br>Last updated: ${new Date(ambulance.last_updated).toLocaleString()}`);
                            
                            ambulanceMarkers[ambulance.id] = marker;
                        }
                    });
                    
                    // Update informasi ambulance di halaman
                    const statusContainer = document.getElementById('ambulance-status');
                    if (data.length > 0) {
                        let html = '<ul>';
                        data.forEach(ambulance => {
                            const lastUpdated = new Date(ambulance.last_updated).toLocaleString();
                            html += `<li>${ambulance.name} - Terakhir diperbarui: ${lastUpdated}</li>`;
                        });
                        html += '</ul>';
                        statusContainer.innerHTML = html;
                    } else {
                        statusContainer.innerHTML = '<p>Tidak ada ambulance yang aktif saat ini.</p>';
                    }
                })
                .catch(error => console.error('Error fetching ambulance locations:', error));
        }
        
        // Update lokasi setiap 10 detik
        updateAmbulanceLocations();
        setInterval(updateAmbulanceLocations, 10000);
    </script>
</body>
</html>