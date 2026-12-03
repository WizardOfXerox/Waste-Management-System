<?php
session_start();
$currentUserId = $_SESSION['user_id'] ?? null;
$currentAccount = $_SESSION['accountType'] ?? null;
if ($currentUserId === null || $currentAccount != "NFC") {
    header("Location: ../index.php?msg=denied");
    exit();
}

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library NFC Demo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
    <main class="container py-5">
        <h1 class="mb-4 fw-bold"><i class="bi bi-upc-scan me-3"></i>Library NFC</h1>
        <div id="status" class="alert alert-secondary mt-3  ">Ready.</div>

        <div class="d-flex gap-3">
            <button class="btn btn-success" onclick="start('BORROW')"><i class="bi bi-bag-plus me-2"></i>Borrow
                book</button>
            <button class="btn btn-warning" onclick="start('RETURN')"><i class="bi bi-arrow-return-left me-2"></i>Return
                book</button>
        </div>
    </main>

    <script>
        const statusBox = document.getElementById("status");

        async function postApi(action, data) {
            const body = new URLSearchParams(data);
            const r = await fetch("../Controller/serialBridge.php?api=" + action, { method: "POST", body });
            const j = await r.json();
            if (!r.ok || !j.ok) throw new Error(j.error || "Request failed");
            return j;
        }
        async function start(mode) {
            try {
                const j = await postApi("start", { mode });
                statusBox.textContent = j.message;
            } catch (e) { statusBox.textContent = e.message; }
        }
        async function writeTag(type, inputId) {
            try {
                const id = document.getElementById(inputId).value.trim();
                const j = await postApi("write", { type, id });
                statusBox.textContent = j.message;
            } catch (e) { statusBox.textContent = e.message; }
        }
        async function poll() {
            try {
                const r = await fetch("../Controller/serialBridge.php?api=poll");
                const j = await r.json();

                if (!r.ok || !j.ok) {
                    statusBox.textContent = j.error || "Request failed.";
                    return;
                }

                if (j.messages?.length) {
                    statusBox.textContent = j.messages.join(" ");
                }
            } catch (e) {
                statusBox.textContent = e.message || "Could not contact the server.";
            }
        }

        setInterval(poll, 1000);
    </script>
</body>

</html>