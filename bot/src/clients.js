const { Client, LocalAuth } = require("whatsapp-web.js");
const handlers = require("./handlers");

if (!process.env.CLIENTS) {
  console.error("❌ ERROR: Variable CLIENTS tidak ditemukan di file .env");
  process.exit(1);
}

const CLIENT_IDS = process.env.CLIENTS
  .split(",")
  .map((s) => s.trim())
  .filter(Boolean);

const HEADLESS = process.env.HEADLESS?.toLowerCase() === "false" ? false : true;
const AUTH_PATH = process.env.AUTH_PATH || "./.wwebjs_auth";

console.log("AUTH_PATH:", AUTH_PATH);
console.log("HEADLESS:", HEADLESS);
console.log("CLIENT_IDS:", CLIENT_IDS);

function initClients() {
  const clients = {};

  CLIENT_IDS.forEach((clientId) => {
    console.log(`🔄 Inisialisasi WhatsApp client: ${clientId}`);

    const client = new Client({
      authStrategy: new LocalAuth({
        clientId,
        dataPath: AUTH_PATH,
      }),
      puppeteer: {
        headless: HEADLESS,
        timeout: 60000,
        args: [
          "--no-sandbox",
          "--disable-setuid-sandbox",
          "--disable-dev-shm-usage",
          "--disable-gpu",
          "--disable-extensions",
          "--disable-background-timer-throttling",
          "--disable-backgrounding-occluded-windows",
          "--disable-renderer-backgrounding",
        ],
      },
    });

    client.on("loading_screen", (percent, message) => {
      console.log(`[${clientId}] LOADING: ${percent}% - ${message}`);
    });

    client.on("auth_failure", (msg) => {
      console.error(`[${clientId}] AUTH FAILURE:`, msg);
    });

    client.on("disconnected", (reason) => {
      console.warn(`[${clientId}] DISCONNECTED: ${reason}`);
      setTimeout(() => client.initialize(), 15000);
    });

    client.on("qr", handlers.onQr(clientId));
    client.on("ready", handlers.onReady(clientId));
    client.on("message", handlers.onMessage(clientId, client));

    client.initialize();
    clients[clientId] = client;
  });

  return clients;
}

module.exports = { initClients };
