<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>QR — <?= htmlspecialchars($station['name_ar']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Cairo', Arial, sans-serif;
            background: #f0f4f8;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh;
            padding: 2rem;
        }
        .qr-print-wrapper {
            width: 350px;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }
        .qr-print-top {
            background: #1565C0;
            color: #fff;
            padding: 1.5rem;
            text-align: center;
        }
        .qr-city-logo {
            font-size: 0.75rem; opacity: 0.8; margin-bottom: 0.25rem;
        }
        .qr-city-logo i { margin-left: 4px; }
        .qr-station-name {
            font-size: 1.35rem; font-weight: 900; line-height: 1.2;
        }
        .qr-station-code {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            border-radius: 6px;
            padding: 2px 10px;
            font-size: 0.82rem;
            margin-top: 0.35rem;
        }
        .qr-station-zone {
            font-size: 0.72rem; opacity: 0.75; margin-top: 0.2rem;
        }
        .qr-print-body {
            padding: 1.5rem;
            text-align: center;
        }
        #qrPrintCode { display: flex; justify-content: center; margin-bottom: 1rem; }
        .qr-scan-instruction {
            font-size: 0.82rem; color: #444;
            margin-bottom: 0.75rem; line-height: 1.5;
        }
        .qr-scan-instruction i { font-size: 1.1rem; color: #1565C0; }
        .qr-url {
            font-size: 0.62rem; color: #888;
            word-break: break-all; margin-bottom: 1rem;
        }
        .qr-routes {
            display: flex; flex-wrap: wrap; gap: 4px; justify-content: center;
            margin-bottom: 1rem;
        }
        .qr-route-badge {
            padding: 2px 10px; border-radius: 6px;
            font-weight: 800; font-size: 0.78rem; color: #fff;
            background: #1565C0;
        }
        .qr-print-footer {
            background: #f8fafc; border-top: 1px solid #e8ecf0;
            padding: 0.75rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .qr-footer-logo {
            font-size: 0.68rem; color: #888; font-weight: 600;
        }
        .qr-footer-brand {
            font-size: 0.72rem; color: #1565C0; font-weight: 700;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .qr-print-wrapper { box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div>
        <!-- Print Wrapper -->
        <div class="qr-print-wrapper">
            <div class="qr-print-top">
                <div class="qr-city-logo">
                    <i>🚌</i> مدينة حمص — خطوط وسائل النقل
                </div>
                <div class="qr-station-name"><?= htmlspecialchars($station['name_ar']) ?></div>
                <div class="qr-station-code"><?= htmlspecialchars($station['code']) ?></div>
                <?php if ($station['zone']): ?>
                <div class="qr-station-zone">
                    📍 <?= htmlspecialchars($station['zone']) ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="qr-print-body">
                <div id="qrPrintCode"></div>

                <div class="qr-scan-instruction">
                    <i>📱</i><br>
                    وجّه كاميرا هاتفك نحو الرمز<br>
                    لمعرفة مواعيد الباصات القادمة
                </div>

                <?php if (!empty($station['routes'])): ?>
                <div class="qr-routes">
                    <?php foreach (explode(',', $station['routes']) as $rc): ?>
                    <span class="qr-route-badge"><?= trim($rc) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="qr-url">
                    <?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>
                </div>
            </div>

            <div class="qr-print-footer">
                <div class="qr-footer-logo">City Transport — Homs</div>
                <div class="qr-footer-brand">خطوط وسائل النقل</div>
            </div>
        </div>

        <!-- Print Button (screen only) -->
        <div class="text-center mt-3 no-print">
            <button onclick="window.print()" style="background:#1565C0;color:#fff;border:none;border-radius:8px;padding:0.6rem 1.5rem;font-family:Cairo,Arial;font-size:0.9rem;cursor:pointer">
                🖨️ طباعة البطاقة
            </button>
            <button onclick="window.close()" style="background:#f0f4f8;color:#555;border:none;border-radius:8px;padding:0.6rem 1.5rem;font-family:Cairo,Arial;font-size:0.9rem;cursor:pointer;margin-right:8px">
                ✕ إغلاق
            </button>
        </div>
    </div>

    <script>
    new QRCode(document.getElementById('qrPrintCode'), {
        text: '<?= BASE_URL ?>/station/qr/<?= $station['qr_token'] ?>',
        width: 220, height: 220,
        colorDark: '#1565C0',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    // Auto-print if in iframe
    window.addEventListener('load', function() {
        if (window.location.search.includes('autoprint')) {
            setTimeout(() => window.print(), 500);
        }
    });
    </script>
</body>
</html>
