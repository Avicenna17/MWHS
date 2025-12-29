const axios = require("axios");

async function sendToLaravel(payload) {
    try {
        const response = await axios.post(
            process.env.LARAVEL_API_URL,
            payload,
            {
                timeout: 20000,
                headers: {
                    "Content-Type": "application/json",
                    "X-API-KEY": process.env.LARAVEL_API_KEY,
                },
            }
        );

        return response.data;
    } catch (err) {
        console.error("ERROR SEND TO LARAVEL:", err.message);
        return null;
    }
}

module.exports = { sendToLaravel };