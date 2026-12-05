<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Shipment — GM Cargo & Logistics</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #162e3a 0%, #1f4050 55%, #183442 100%);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .tracking-box {
            max-width: 560px;
            width: 92%;
            margin: 65px auto;
            padding: 38px 32px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 18px;
            backdrop-filter: blur(12px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
        }
        .tracking-box h1 { color: #f1c40f; font-size: 28px; margin-bottom: 6px; }
        .tracking-box h2 { color: #dce6ec; font-size: 16px; font-weight: 400; margin-bottom: 24px; }

        input {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 14px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: #eef4fa;
            color: #123456;
            font-size: 15px;
            font-weight: 600;
            outline: none;
        }
        button[type="submit"] {
            width: 100%;
            padding: 14px 20px;
            background: #e63946;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button[type="submit"]:hover { background: #ff4757; }

        #result { margin-top: 24px; line-height: 1.8; font-size: 15px; }
        .result-card {
            background: rgba(0, 0, 0, 0.28);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #2ecc71;
        }
        .result-card h3 { color: #2ecc71; margin-bottom: 10px; }
        footer {
            margin-top: auto;
            background: #0d1d26;
            text-align: center;
            padding: 22px;
            color: #9cb0bc;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="tracking-box">
        <h1>GM Cargo & Logistics</h1>
        <h2>Track Your Shipment</h2>

        <form id="trackingForm">
            <input
                type="text"
                id="tracking_id"
                placeholder="Enter Tracking ID (e.g. GMC-CRG-2026-0001)"
                required
            >
            <button type="submit"><i class="fas fa-search"></i> Track Now</button>
        </form>

        <div id="result"></div>
    </div>

    <footer>
        <p>&copy; 2026 GM Cargo & Logistics. All Rights Reserved.</p>
    </footer>

    <script>
        const form = document.getElementById("trackingForm");

        form.addEventListener("submit", function(event) {
            event.preventDefault();

            const trackingId = document.getElementById("tracking_id").value.trim();
            const result = document.getElementById("result");

            result.innerHTML = "<p style='color:#f1c40f;'>Searching shipment...</p>";

            fetch("api/track-shipment.php?tracking_id=" + encodeURIComponent(trackingId))
                .then(response => response.text())
                .then(rawText => {
                    try {
                        const data = JSON.parse(rawText);
                        if (data.success) {
                            result.innerHTML = `
                                <div class="result-card">
                                    <h3><i class="fas fa-check-circle"></i> Shipment Found!</h3>
                                    <p><strong>Tracking ID:</strong> ${escapeHTML(data.data.tracking_id)}</p>
                                    <p><strong>Product:</strong> ${escapeHTML(data.data.product_name)}</p>
                                    <p><strong>Weight:</strong> ${escapeHTML(data.data.weight)} KG</p>
                                    <p><strong>Shipping Method:</strong> ${escapeHTML(data.data.shipping_method)}</p>
                                    <p><strong>Status:</strong> <span style="color:#f1c40f; font-weight:bold;">${escapeHTML(data.data.status)}</span></p>
                                    <p><strong>Created At:</strong> ${escapeHTML(data.data.created_at)}</p>
                                </div>
                            `;
                        } else {
                            result.innerHTML = `<p style="color:#ff6b6b;"><i class="fas fa-times-circle"></i> ${escapeHTML(data.message)}</p>`;
                        }
                    } catch (e) {
                        result.innerHTML = `<p style="color:#ff6b6b;">Server Error: ${escapeHTML(rawText)}</p>`;
                    }
                })
                .catch(error => {
                    result.innerHTML = `<p style="color:#ff6b6b;">Network error! Please try again.</p>`;
                    console.error(error);
                });
        });

        function escapeHTML(value) {
            return String(value).replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }
    </script>

</body>
</html>
