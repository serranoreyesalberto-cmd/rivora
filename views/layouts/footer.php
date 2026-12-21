</main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2026 RIVORA - Gestión de ligas locales</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const contenedorMapa = document.getElementById('mapa-sedes');
        if (contenedorMapa) {
            const mapa = L.map('mapa-sedes').setView([40.29171732688337, -3.4272317276073543], 15)

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(mapa);

        L.marker([40.29171732688337, -3.4272317276073543])
            .addTo(mapa)
            .bindPopup('<b>Sede Principal RIVORA</b><br>Ciudad del Fútbol, Arganda del Rey.')
            .openPopup();
    }
    </script>
</body>
</html>