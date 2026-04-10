<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | Conservation Map</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="css/styles.css">
    <style>
        #conservation-map { height: 500px; width: 100%; border-radius: 24px; margin: 1.5rem 0; z-index: 1; }
        .map-legend { background: white; padding: 1rem; border-radius: 16px; margin-top: 1rem; display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center; border: 1px solid #d0e8cf; }
        .legend-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; }
        .legend-color { width: 20px; height: 20px; border-radius: 50%; }
        .legend-color.green { background: #27ae60; }
        .legend-color.orange { background: #e67e22; }
        .legend-color.red { background: #e74c3c; }
        .legend-color.blue { background: #3498db; }
        .map-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 2rem 0; }
        .map-stat-card { background: #eaf7ea; padding: 1rem; border-radius: 16px; text-align: center; }
        .location-list { max-height: 400px; overflow-y: auto; background: #f9fff7; border-radius: 20px; padding: 1rem; border: 1px solid #d0e8cf; }
        .location-item { padding: 0.8rem; border-bottom: 1px solid #e0f0de; cursor: pointer; transition: background 0.2s; }
        .location-item:hover { background: #e8f5e9; }
        .location-item h4 { color: #1b5e20; margin-bottom: 0.3rem; }
        .map-controls { display: flex; gap: 1rem; margin: 1rem 0; flex-wrap: wrap; }
        .map-filter-btn { background: white; border: 1px solid #c8e6c9; padding: 0.5rem 1.2rem; border-radius: 40px; cursor: pointer; font-family: 'Lora', serif; transition: all 0.2s; }
        .map-filter-btn.active, .map-filter-btn:hover { background: #2e7d32; color: white; border-color: #2e7d32; }
        .map-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem; }
        @media (max-width: 860px) { .map-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="page-content container">
        <div class="page-header"><h1>Wildlife Conservation Map</h1><div class="title-underline"></div><p>Explore protected areas, wildlife hotspots, and recent incident locations</p></div>
        <div class="map-controls"><button class="map-filter-btn active" data-filter="all">All Locations</button><button class="map-filter-btn" data-filter="protected">Protected Areas</button><button class="map-filter-btn" data-filter="hotspot">Wildlife Hotspots</button><button class="map-filter-btn" data-filter="incident">Recent Incidents</button><button class="map-filter-btn" data-filter="rehab">Rehabilitation Centers</button></div>
        <div class="map-grid">
            <div><div id="conservation-map"></div><div class="map-legend"><div class="legend-item"><div class="legend-color green"></div><span>Protected Area</span></div><div class="legend-item"><div class="legend-color orange"></div><span>Wildlife Hotspot</span></div><div class="legend-item"><div class="legend-color red"></div><span>Recent Incident</span></div><div class="legend-item"><div class="legend-color blue"></div><span>Rehabilitation Center</span></div></div></div>
            <div><div class="map-stats"><div class="map-stat-card"><i class="fas fa-tree"></i><h3>45+</h3><p>Protected Areas</p></div><div class="map-stat-card"><i class="fas fa-paw"></i><h3>28</h3><p>Wildlife Hotspots</p></div><div class="map-stat-card"><i class="fas fa-exclamation-triangle"></i><h3>12</h3><p>Active Incidents</p></div></div><div class="location-list" id="locationList"><h3><i class="fas fa-map-marker-alt"></i> Key Locations</h3><div id="locations-container"></div></div></div>
        </div>
        <div style="margin-top: 2rem; background: #eef5ea; padding: 1.5rem; border-radius: 24px;"><h3><i class="fas fa-info-circle"></i> About This Map</h3><p>This interactive map shows conservation areas, wildlife hotspots, and recent incident reports submitted by WildGuard members. Click on any marker to learn more about that location. Use the filters above to focus on specific types of locations. The data is updated weekly based on field reports and satellite monitoring.</p></div>
    </main>

    <footer><div class="container footer-grid"><div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard</h3><p>Preserving biodiversity through community action.</p></div><div class="footer-col"><h4>Explore</h4><ul><li><a href="about.php">Mission</a></li><li><a href="impacts.php">Threats</a></li><li><a href="map.php">Conservation Map</a></li></ul></div><div class="footer-col"><h4>Support</h4><ul><?php if (isset($_SESSION['user_id'])): ?><li><a href="dashboard.php">Dashboard</a></li><?php else: ?><li><a href="login.php">Join Us</a></li><?php endif; ?><li><a href="contact.php">Contact</a></li><li><a href="report.php">Report Incident</a></li></ul></div><div class="footer-col"><h4>Follow</h4><div class="social-icons"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-facebook"></i></a></div></div></div><div class="footer-bottom"><p>&copy; 2025 WildGuard</p></div></footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="js/script.js"></script>
    <script>
        let map, markers = [];
        const locations = [
            { name: "Maasai Mara Reserve", lat: -1.4931, lng: 35.1439, type: "protected", description: "Famous for wildebeest migration, home to lions, elephants, and leopards", icon: "green" },
            { name: "Amboseli National Park", lat: -2.644, lng: 37.255, type: "protected", description: "Large elephant population with views of Mount Kilimanjaro", icon: "green" },
            { name: "Tsavo East National Park", lat: -2.778, lng: 38.771, type: "protected", description: "One of Kenya's oldest and largest parks", icon: "green" },
            { name: "Serengeti National Park", lat: -2.333, lng: 34.833, type: "protected", description: "UNESCO World Heritage site, great migration", icon: "green" },
            { name: "Borneo Rainforest", lat: 0.5, lng: 114.5, type: "hotspot", description: "Critical habitat for orangutans and proboscis monkeys", icon: "orange" },
            { name: "Amazon Basin", lat: -3.465, lng: -62.215, type: "hotspot", description: "Largest tropical rainforest, jaguar and river dolphin habitat", icon: "orange" },
            { name: "Poaching Incident - Tsavo", lat: -2.9, lng: 38.5, type: "incident", description: "Elephant poaching reported - March 2025", icon: "red" },
            { name: "Nairobi Wildlife Rehabilitation", lat: -1.374, lng: 36.733, type: "rehab", description: "Orphaned elephant and rhino rehabilitation center", icon: "blue" }
        ];
        const iconConfig = { green: { iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png', shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png', iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34] }, orange: { iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-orange.png', shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png', iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34] }, red: { iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png', shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png', iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34] }, blue: { iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png', shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png', iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34] } };
        function initMap() { map = L.map('conservation-map').setView([10, 20], 2); L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>', subdomains: 'abcd', maxZoom: 19 }).addTo(map); loadMarkers('all'); loadLocationList('all'); }
        function loadMarkers(filter) { markers.forEach(m => map.removeLayer(m)); markers = []; const filtered = filter === 'all' ? locations : locations.filter(l => l.type === filter); filtered.forEach(location => { const customIcon = L.icon(iconConfig[location.icon]); const marker = L.marker([location.lat, location.lng], { icon: customIcon }).addTo(map).bindPopup(`<b>${location.name}</b><br>${location.description}<br><i>Type: ${getTypeName(location.type)}</i><br><a href="report.php" style="color: #2e7d32;">Report related issue</a>`); markers.push(marker); }); }
        function loadLocationList(filter) { const container = document.getElementById('locations-container'); const filtered = filter === 'all' ? locations : locations.filter(l => l.type === filter); container.innerHTML = filtered.map(loc => `<div class="location-item" onclick="flyToLocation(${loc.lat}, ${loc.lng}, '${loc.name}')"><h4><i class="fas fa-map-pin"></i> ${loc.name}</h4><p>${loc.description}</p><small style="color: #2e7d32;">${getTypeName(loc.type)}</small></div>`).join(''); }
        function getTypeName(type) { const types = { 'protected': 'Protected Area', 'hotspot': 'Wildlife Hotspot', 'incident': 'Recent Incident', 'rehab': 'Rehabilitation Center' }; return types[type] || type; }
        function flyToLocation(lat, lng, name) { map.flyTo([lat, lng], 8, { duration: 1.5 }); setTimeout(() => { const marker = markers.find(m => { const ll = m.getLatLng(); return Math.abs(ll.lat - lat) < 0.01 && Math.abs(ll.lng - lng) < 0.01; }); if (marker) marker.openPopup(); }, 1600); }
        document.querySelectorAll('.map-filter-btn').forEach(btn => { btn.addEventListener('click', function() { document.querySelectorAll('.map-filter-btn').forEach(b => b.classList.remove('active')); this.classList.add('active'); const filter = this.dataset.filter; loadMarkers(filter); loadLocationList(filter); }); });
        document.addEventListener('DOMContentLoaded', initMap);
    </script>
</body>
</html>