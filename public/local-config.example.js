// Copy to local-config.js (gitignored) and fill in your own values.
// The main Bitcoin dashboard does not need this file.
// Do not commit local-config.js.
window.BTC_STALKER_CONFIG = {
  // news.html only. Leave blank to call rss2json without a key.
  rss2jsonApiKey: "",

  // speedcam.html and traffic.html. Your own camera API origin, no trailing slash.
  speedcamApiBase: "",

  // btc-charts.html and market-watch.html. Home Assistant long-lived token stays here.
  ha: {
    url: "",
    token: "",
    entities: {
      hotSide: "",
      coolSide: "",
      humidity: "",
      minerWatts: "",
      ceramicHeater: "",
      heatLamp: "",
      light: "",
      camera: ""
    },
    energy: {
      liveUsage: "",
      solarNow: "",
      costToday: "",
      monthKwh: "",
      solarMonth: "",
      // { base: "entity_base_name", name: "Label" }
      powerUsers: []
    },
    sensors: {
      gasCostToday: "",
      gasCostMonth: "",
      gasCostWeek: "",
      furnaceEnergyToday: "",
      furnaceEnergyMonth: "",
      totalDown: "",
      totalUp: "",
      sewerLeak: ""
    }
  },

  // migrate-firebase-to-mysql.html only.
  firebase: {
    apiKey: "",
    authDomain: "",
    databaseURL: "",
    projectId: "",
    storageBucket: "",
    messagingSenderId: "",
    appId: ""
  }
};
