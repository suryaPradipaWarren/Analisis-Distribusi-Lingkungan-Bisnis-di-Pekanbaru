import './style.css';
import { Map, View } from 'ol';
import TileLayer from 'ol/layer/Tile';
import OSM from 'ol/source/OSM';
import VectorLayer from 'ol/layer/Vector';
import VectorSource from 'ol/source/Vector';
import GeoJSON from 'ol/format/GeoJSON';
import { fromLonLat } from 'ol/proj';
import { Icon, Style, Fill } from 'ol/style';
import Overlay from 'ol/Overlay';

// === Layer Definitions ===
// Layer for Riau Polygon
const kabRiau = new VectorLayer({
  background: '#1a2b39',
  source: new VectorSource({
    url: 'data/MapPolygonPekanbaru.json',
    format: new GeoJSON(),
  }),
  style: {
    'fill-color': [
      'interpolate',
      ['linear'],
      ['get', 'FID'],
      1,
      '#00eb95',
      13,
      '#eb0000',
    ],
  },
});


const cafe = new VectorLayer({
  source: new VectorSource({
    url: 'data/datanew.json',
    format: new GeoJSON(),
  }),
  style: new Style({
    image: new Icon({
      anchor: [0.5, 46],
      anchorXUnits: 'flaticon',
      anchorYUnits: 'pixels',
      src: 'icon/logo.png',
      width: 32,
      height: 32,
    }),
  }),
});

const kat1 = new VectorLayer({
  source: new VectorSource({
    url: 'data/kat1.json',
    format: new GeoJSON(),
  }),
  style: new Style({
    fill: new Fill({
      color: 'rgb(160, 35, 52, 0.45)'  // Warna dengan opacity 45%
    })
  }),
});

const kat2 = new VectorLayer({
  source: new VectorSource({
    url: 'data/kat2.json',
    format: new GeoJSON(),
  }),
  style: new Style({
    fill: new Fill({
      color: 'rgb(255, 173, 96, 0.45)'  // Warna dengan opacity 45%
    })
  }),
});

const kat3 = new VectorLayer({
  source: new VectorSource({
    url: 'data/kat3.json',
    format: new GeoJSON(),
  }),
  style: new Style({
    fill: new Fill({
      color: 'rgb(255, 238, 173, 0.45)'  // Warna dengan opacity 45%
    })
  }),
});

const kat4 = new VectorLayer({
  source: new VectorSource({
    url: 'data/kat4.json',
    format: new GeoJSON(),
  }),
  style: new Style({
    fill: new Fill({
      color: 'rgb(150, 206, 180, 0.45)'  // Warna dengan opacity 45%
    })
  }),
});

// === Map Setup ===
const map = new Map({
  target: 'map',
  layers: [
    new TileLayer({
      source: new OSM()
    }), kabRiau, kat1, kat2, kat3, kat4, cafe
  ],
  view: new View({
    center: fromLonLat([101.48, 0.55]),
    zoom: 12
  }),
});

// === Overlay and Popup Configuration ===
const container = document.getElementById('popup');
const contentElement = document.getElementById('popup-content');
const closer = document.getElementById('popup-closer');

const popup = new Overlay({
  element: document.getElementById('popup'),
  positioning: 'top-center',
  stopEvent: false,
  offset: [0, 0]
});
map.addOverlay(popup);
map.on('singleclick', function (evt) {
  const feature = map.forEachFeatureAtPixel(evt.pixel, function (feat) {
    return feat;
  });
  if (feature) {
    const coordinates = feature.getGeometry().getCoordinates();
    let content = '<h3>Informasi Fitur</h3>';
    content += '<p>Nama Cafe/Rumah Makan: <strong>' + feature.get('Nama_Bisnis') + '</strong></p>' + '<p>Jumlah Karyawan: <strong>' + feature.get('jlh_karyawan') 
    + '</p>' + '</strong></p>' + '<p>Jam Operasional: <strong>' + feature.get('jam_buka') + ' - ' + feature.get('jam_tutup') + '</strong></p>' + '<p>Frekuensi Keramaian: <strong>' + feature.get('frekuensi_kunjungan') + '</strong></p>';

    const fotoUrl = feature.get('foto'); // Pastikan atribut 'foto_url' ada pada data fitur
    if (fotoUrl) {
      content += '<p><strong>Foto:</strong></p>';
      content += '<img src="' + fotoUrl + '" alt="Foto Cafe" style="width:100%;max-width:300px;height:auto;border-radius:8px;box-shadow:0 4px 6px rgba(0,0,0,0.1);">';
    }

    document.getElementById('popup-content').innerHTML = content;

    popup.setPosition(coordinates);
  } else {
    popup.setPosition(undefined);
  }
});

// === Highlight Features on Pointer Move ===
const featureOverlay = new VectorLayer({
  source: new VectorSource(),
  map: map,
  style: {
    'stroke-color': 'rgba(255, 255, 255, 0.7)',
    'stroke-width': 2,
  },
});

let highlight;
const highlightFeature = function (pixel) {
  const feature = map.forEachFeatureAtPixel(pixel, (feat) => feat);

  if (feature !== highlight) {
    if (highlight) {
      featureOverlay.getSource().removeFeature(highlight);
    }
    if (feature) {
      featureOverlay.getSource().addFeature(feature);
    }
    highlight = feature;
  }
};

const displayFeatureInfo = function (pixel) {
  const feature = map.forEachFeatureAtPixel(pixel, function (feat) {
    return feat;
  });
  const info = document.getElementById('info');
  if (feature) {
    info.innerHTML = feature.get('Kabupaten') || '&nbsp;';
  } else {
    info.innerHTML = '&nbsp;';
  }
};

map.on('pointermove', function (evt) {
  if (evt.dragging) {
    popup.setPosition(undefined);
  }
  const pixel = map.getEventPixel(evt.originalEvent);
  highlightFeature(pixel);
  displayFeatureInfo(pixel);
});
// === Layer Visibility Toggle ===
const polygonLayerCheckbox = document.getElementById('polygon');
const pointLayerCheckbox = document.getElementById('point');

polygonLayerCheckbox.addEventListener('change', function () {
  kabRiau.setVisible(this.checked);
});

pointLayerCheckbox.addEventListener('change', function () {
  cafe.setVisible(this.checked);
});

const kat1Checkbox = document.getElementById('kat1');
const kat2Checkbox = document.getElementById('kat2');
const kat3Checkbox = document.getElementById('kat3');
const kat4Checkbox = document.getElementById('kat4');

// Event listener untuk mengontrol visibilitas layer kat1
kat1Checkbox.addEventListener('change', function () {
  kat1.setVisible(this.checked);
});

// Event listener untuk mengontrol visibilitas layer kat2
kat2Checkbox.addEventListener('change', function () {
  kat2.setVisible(this.checked);
});

// Event listener untuk mengontrol visibilitas layer kat3
kat3Checkbox.addEventListener('change', function () {
  kat3.setVisible(this.checked);
});

// Event listener untuk mengontrol visibilitas layer kat4
kat4Checkbox.addEventListener('change', function () {
  kat4.setVisible(this.checked);
});