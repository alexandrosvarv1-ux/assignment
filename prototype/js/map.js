/** Χάρτης Leaflet με marker στη θέση της βιβλιοθήκης. */
var position = [37.9755, 23.7348];
var map = L.map("map").setView(position, 16);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
  maxZoom: 19,
  attribution: "&copy; OpenStreetMap"
}).addTo(map);

L.marker(position).addTo(map).bindPopup("Δημοτική Βιβλιοθήκη Πλατείας");
