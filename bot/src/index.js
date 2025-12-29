require("dotenv").config();

const express = require("express");
const { initClients } = require("./clients");

const app = express();
app.use(express.json());

const clients = initClients();

/**
 * Endpoint untuk mengirim pesan dari luar (misal dari Laravel ke user)
 * Ini opsional, tapi kita siapkan sekalian.
 * Body:
 * {
 *   "client_id": "bakorwil_3",
 *   "phone": "6281234567890",
 *   "message": "Halo, ini pesan dari sistem"
 * }
 */
app.post("/send-message", async (req, res) => {
    const { client_id, phone, message } = req.body;

    if (!clients[client_id]) {
        return res.status(404).json({
            success: false,
            error: "Client tidak ditemukan",
        });
    }

    try {
        const jid = `${phone}@c.us`;
        await clients[client_id].sendMessage(jid, message);

        res.json({ success: true });
    } catch (err) {
        console.error("Gagal mengirim pesan:", err.message);
        res.status(500).json({
            success: false,
            error: err.message,
        });
    }
});

const port = process.env.PORT || 3001;
app.listen(port, "0.0.0.0", () => {
  console.log(`WhatsApp Bot listening on port ${port}`);
});
