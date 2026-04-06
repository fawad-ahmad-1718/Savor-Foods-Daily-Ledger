<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Savor Foods — Daily Sales Report</title>
 
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Mono:wght@400;500&display=swap');
        :root {
            --brand-gold:  #D4A853;
            --brand-ember: #C0392B;
            --bg-dark:     #0d0d0d;
            --bg-card:     #161616;
        }
 
        body {
            background-color: var(--bg-dark);
            font-family: 'DM Mono', monospace;
            color: #e8e0d0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
 
        /* Subtle grain overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }
 
        .report-card {
            background: var(--bg-card);
            border: 1px solid #2a2a2a;
            border-top: 3px solid var(--brand-gold);
            border-radius: 4px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 640px;
            position: relative;
            z-index: 1;
            box-shadow: 0 24px 64px rgba(0,0,0,0.7);
        }
 
        /* Header */
        .report-header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid #2a2a2a;
            padding-bottom: 1.5rem;
        }
 
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--brand-gold);
            letter-spacing: 0.04em;
            line-height: 1;
        }
 
        .report-title {
            font-size: 0.7rem;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: #666;
            margin-top: 0.4rem;
        }
 
        .report-date {
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            color: #444;
            margin-top: 0.25rem;
        }
 
        /* Table overrides */
        .table.table-dark {
            --bs-table-bg:          #1c1c1c;
            --bs-table-striped-bg:  #202020;
            --bs-table-hover-bg:    #282820;
            --bs-table-border-color: #2a2a2a;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 0;
        }
 
        .table thead th {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--brand-gold);
            border-bottom: 1px solid #333 !important;
            padding: 0.85rem 1rem;
            font-weight: 500;
        }
 
        .table tbody tr {
            transition: background 0.15s ease;
        }
 
        .table tbody tr:last-child td {
            border-bottom: none;
        }
 
        .table tbody td {
            padding: 0.85rem 1rem;
            font-size: 0.88rem;
            vertical-align: middle;
            border-color: #242424;
        }
 
        .td-item {
            color: #d4cfc6;
        }
 
        .td-qty {
            text-align: right;
            font-weight: 500;
        }
 
        /* Colour-coded quantity badge */
        .qty-badge {
            display: inline-block;
            min-width: 56px;
            text-align: center;
            padding: 2px 10px;
            border-radius: 2px;
            font-size: 0.82rem;
            letter-spacing: 0.05em;
        }
 
        .qty-high   { background: rgba(212,168,83,0.12); color: var(--brand-gold); }
        .qty-mid    { background: rgba(255,255,255,0.06); color: #b0a898; }
        .qty-low    { background: rgba(192,57,43,0.12);  color: #c0796f; }
 
        /* Footer */
        .report-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid #2a2a2a;
        }
 
        .total-label {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #555;
        }
 
        .total-value {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--brand-gold);
        }
 
        .total-unit {
            font-size: 0.65rem;
            color: #555;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
 
<?php
    /* =============================================
       SERVER LOGIC — pure PHP, no HTML here
       ============================================= */
 
    $dailySales = [
        "Chicken Pulao"  => 450,
        "Zinger Burger"  => 200,
        "Fries"          => 150,
    ];
 
    $totalUnits = array_sum($dailySales);
    $maxQty     = max($dailySales);
 
    /* Helper: assign a CSS class based on relative quantity */
    function qtyClass(int $qty, int $max): string {
        $ratio = $qty / $max;
        if ($ratio >= 0.75) return 'qty-high';
        if ($ratio >= 0.40) return 'qty-mid';
        return 'qty-low';
    }
 
    /* Today's date formatted nicely */
    $reportDate = date('l, F j, Y');
?>
 
<!-- =============================================
     UI STRUCTURE — Bootstrap + custom CSS
     ============================================= -->
 
<div class="report-card">
 
    <div class="report-header">
        <div class="brand-name">Savor Foods</div>
        <div class="report-title">End-of-Day Sales Report</div>
        <div class="report-date"><?= htmlspecialchars($reportDate) ?></div>
    </div>
 
    <table class="table table-dark table-striped table-hover">
        <thead>
            <tr>
                <th>Item</th>
                <th style="text-align:right;">Qty Sold</th>
            </tr>
        </thead>
        <tbody>
 
            <?php foreach ($dailySales as $item => $quantity): ?>
 
                <tr>
                    <td class="td-item"><?= htmlspecialchars($item) ?></td>
                    <td class="td-qty">
                        <span class="qty-badge <?= qtyClass($quantity, $maxQty) ?>">
                            <?= $quantity ?>
                        </span>
                    </td>
                </tr>
 
            <?php endforeach; ?>
 
        </tbody>
    </table>
 
    <div class="report-footer">
        <span class="total-label">Total Units Sold</span>
        <span>
            <span class="total-value"><?= $totalUnits ?></span>
            <span class="total-unit">&nbsp;units</span>
        </span>
    </div>
 
</div>
 
<!-- Bootstrap 5 JS (optional, included for completeness) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>