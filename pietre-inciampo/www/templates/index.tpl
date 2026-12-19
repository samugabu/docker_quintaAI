<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Archivio della deportazione · Brescia</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <span class="brand-icon">A</span>
      <span>ARCHIVIO <em>DEPORTAZIONE</em></span>
    </div>
    <span class="top-label">Memoria · 1943–1945</span>
  </header>
  <main>
    <section class="intro"><span class="eyebrow">Archivio biografico</span>
      <h1>Vite, nomi,<br><i>memoria.</i></h1>
      <p>Due storie dalla banca dati dei deportati bresciani. Ricordare le persone, oltre i numeri.</p>
      <div class="count">
        <span>02</span> schede biografiche
      </div>
    </section>
    <br>
    <section class="mappa-sezione">
      <span class="eyebrow">Pietre d’inciampo</span>
      <h2>Dove vivevano</h2>
      <div id="mappa" data-punti="{{punti}}"></div>
    </section>
    <section class="records">
      {{records}}
    </section>
    <footer>
      <span>Archivio commemorativo · Brescia</span>
      <span>Fonti: ANED Brescia</span>
    </footer>
  </main>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    const el = document.getElementById('mappa');
    const punti = JSON.parse(el.dataset.punti || '[]');
    const mappa = L.map(el, { scrollWheelZoom: false }).setView([45.5416, 10.2118], 13);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(mappa);
    const icona = L.divIcon({
      className: 'pin',
      html: '<span></span>',
      iconSize: [22, 22],
      iconAnchor: [11, 11],
      popupAnchor: [0, -12]
    });
    const coordinate = [];
    punti.forEach(function (p) {
      const box = document.createElement('div');
      const nome = document.createElement('strong');
      nome.textContent = p.nome;
      const date = document.createElement('span');
      date.textContent = p.nascita + ' – ' + p.morte;
      const link = document.createElement('a');
      link.href = '#' + p.slug;
      link.textContent = 'Vai alla scheda';
      box.append(nome, date, link);
      L.marker([p.lat, p.lng], { icon: icona }).addTo(mappa).bindPopup(box);
      coordinate.push([p.lat, p.lng]);
    });
    if (coordinate.length > 1) {
      mappa.fitBounds(coordinate, { padding: [50, 50], maxZoom: 17 });
    } else if (coordinate.length === 1) {
      mappa.setView(coordinate[0], 17);
    }
  </script>
</body>
</html>
