const axios = require("axios");
const qrcode = require("qrcode-terminal");

module.exports = {
  onQr: (clientId) => (qr) => {
    console.log("===========================================");
    console.log(`QR untuk client: ${clientId}`);
    console.log("Scan QR berikut untuk login WhatsApp:");
    qrcode.generate(qr, { small: true });
    console.log("===========================================");
  },

  onReady: (clientId) => () => {
    console.log(`🚀 WhatsApp client "${clientId}" siap digunakan!`);
  },

  onMessage: (clientId, client) => async (msg) => {
    try {
      // Abaikan pesan dari grup
      if (msg.from.endsWith("@g.us")) return;

      console.log(`[${clientId}] Pesan masuk dari ${msg.from}: ${msg.body}`);

      // Payload dibuat bersih: cukup yang penting
      const payload = {
        client_id: clientId,
        from: msg.from,       // format WA JID: 628xxxx@c.us
        body: msg.body,
        timestamp: msg.timestamp,
        hasMedia: msg.hasMedia,
      };

      const response = await axios.post(process.env.LARAVEL_API_URL, payload, {
        headers: {
          "Content-Type": "application/json",
          "X-API-KEY": process.env.LARAVEL_API_KEY,
        },
        timeout: 20000,
      });

      // 🔑 Hanya balas kalau Laravel mengirim reply string yang tidak kosong
      const reply = response?.data?.reply;

      if (!response?.data?.success || !reply || typeof reply !== "string" || reply.trim() === "") {
        console.log(
          `[${clientId}] Tidak ada balasan untuk ${msg.from} → diabaikan.`
        );
        return;
      }

      await client.sendMessage(msg.from, reply);
      console.log(`[${clientId}] Auto-reply terkirim ke ${msg.from}`);
    } catch (error) {
      console.error(
        `[${clientId}] ERROR kirim ke Laravel:`,
        error.response?.data || error.message
      );
    }
  },
};
