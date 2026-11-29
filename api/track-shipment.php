
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Track Your Shipment - GM Cargo</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        .tracking-box {
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        input {
            width: 95%;
            padding: 12px;
            margin: 10px 0;
        }

        button {
            padding: 12px 20px;
            cursor: pointer;
        }

        #result {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="tracking-box">

        <h1>GM Cargo & Logistics</h1>

        <h2>Track Your Shipment</h2>

        <form id="trackingForm">

            <input
                type="text"
                id="tracking_id"
                placeholder="Enter Tracking ID"
                required
            >

            <button type="submit">Track Now</button>

        </form>

        <div id="result"></div>

    </div>

    <script>

        const form = document.getElementById("trackingForm");

        form.addEventListener("submit", function(event) {

            event.preventDefault();

            const trackingId = document.getElementById("tracking_id").value.trim();

            const result = document.getElementById("result");

            result.innerHTML = "Searching...";

            fetch("api/track-shipment.php?tracking_id=" + encodeURIComponent(trackingId))

                .then(response => response.json())

                .then(data => {

                    if (data.success) {

                        result.innerHTML = `
                            <h3>Shipment Found!</h3>

                            <p><strong>Tracking ID:</strong> ${escapeHTML(data.data.tracking_id)}</p>

                            <p><strong>Product:</strong> ${escapeHTML(data.data.product_name)}</p>

                            <p><strong>Weight:</strong> ${escapeHTML(data.data.weight)} KG</p>

                            <p><strong>Shipping Method:</strong> ${escapeHTML(data.data.shipping_method)}</p>

                            <p><strong>Status:</strong> ${escapeHTML(data.data.status)}</p>

                            <p><strong>Created At:</strong> ${escapeHTML(data.data.created_at)}</p>
                        `;

                    } else {

                        result.textContent = data.message;

                    }

                })

                .catch(error => {

                    result.textContent = "Something went wrong! Please try again.";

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
