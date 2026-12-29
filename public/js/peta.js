document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('map');

    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    // Membuat peta Jawa Tengah
    const map = L.map('map').setView([-7.150975, 110.140259], 8);

    // Mengambil tampilan peta OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Mengambil data sekolah dari Laravel
    const sekolah = window.dataSekolah || [];
    const bounds = [];

    sekolah.forEach(function (item) {
        const latitude = Number(item.latitude);
        const longitude = Number(item.longitude);

        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
            return;
        }

        // Warna penanda berdasarkan jenjang
        const warna = item.jenjang === 'SMA' ? '#2563eb' : '#f97316';

        const marker = L.circleMarker([latitude, longitude], {
            radius: 9,
            fillColor: warna,
            color: '#ffffff',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(map);

        // Informasi ketika penanda diklik
        marker.bindPopup(`
            <div class="popup-school">
                <strong>${escapeHtml(item.nama_sekolah)}</strong><br>
                ${escapeHtml(item.jenjang)} - ${escapeHtml(item.status)}<br>
                ${escapeHtml(item.kecamatan)}, ${escapeHtml(item.kabupaten_kota)}
            </div>
        `);

        bounds.push([latitude, longitude]);
    });

    // Menyesuaikan peta dengan lokasi sekolah
    if (bounds.length > 0) {
        map.fitBounds(bounds, {
            padding: [30, 30]
        });
    }

    // Mengamankan teks yang ditampilkan di popup
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }
});
