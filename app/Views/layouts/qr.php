<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($title ?? 'موقف') ?> - نقل المدينة</title>

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <!-- QR Page Style -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/qr.css">

    <meta name="refresh-interval" content="<?= REFRESH_INTERVAL ?>">
</head>
<body class="qr-body">
    <?= $content ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const BASE_URL = '<?= BASE_URL ?>';
        const QR_TOKEN = '<?= $station['qr_token'] ?? '' ?>';
        const STATION_ID = <?= $station['id'] ?? 0 ?>;
        const REFRESH_INTERVAL = <?= REFRESH_INTERVAL ?>;
    </script>
    <script src="<?= BASE_URL ?>/assets/js/qr-station.js"></script>
</body>
</html>
