<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartPark – Database Dashboard</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f0f4f8;
      color: #222;
    }

    /* ── Header ── */
    header {
      background: #2E4A7C;
      color: white;
      padding: 18px 32px;
      display: flex;
      align-items: center;
      gap: 14px;
    }
    header h1 { font-size: 1.6rem; }
    header span { font-size: 0.95rem; opacity: 0.75; }

    /* ── Nav ── */
    nav {
      background: #1C3260;
      display: flex;
      gap: 4px;
      padding: 0 24px;
    }
    nav a {
      color: #aac4e8;
      text-decoration: none;
      padding: 12px 18px;
      font-size: 0.9rem;
      transition: background 0.2s;
    }
    nav a:hover, nav a.active { background: #2E4A7C; color: white; }

    /* ── Main layout ── */
    main {
      max-width: 1200px;
      margin: 28px auto;
      padding: 0 20px;
    }

    /* ── Section ── */
    .section { display: none; }
    .section.active { display: block; }

    h2 {
      color: #2E4A7C;
      font-size: 1.25rem;
      margin-bottom: 16px;
      border-left: 4px solid #2E4A7C;
      padding-left: 10px;
    }

    /* ── Cards row ── */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
      gap: 16px;
      margin-bottom: 30px;
    }
    .card {
      background: white;
      border-radius: 8px;
      padding: 20px 16px;
      text-align: center;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }
    .card .num { font-size: 2.2rem; font-weight: 700; color: #2E4A7C; }
    .card .lbl { font-size: 0.82rem; color: #666; margin-top: 4px; }

    /* ── Table ── */
    .table-wrap { overflow-x: auto; margin-bottom: 32px; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      font-size: 0.88rem;
    }
    thead tr { background: #2E4A7C; color: white; }
    th, td { padding: 10px 14px; text-align: left; }
    tbody tr:nth-child(even) { background: #f5f8ff; }
    tbody tr:hover { background: #e8f0fb; }
    .badge {
      display: inline-block;
      padding: 2px 9px;
      border-radius: 12px;
      font-size: 0.78rem;
      font-weight: 600;
    }
    .badge-green  { background: #d4edda; color: #1a6b3c; }
    .badge-yellow { background: #fff3cd; color: #856404; }
    .badge-gray   { background: #e2e3e5; color: #444; }
    .badge-blue   { background: #cce5ff; color: #004085; }

    /* ── Analytics card ── */
    .analytics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
      gap: 20px;
    }
    .query-card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    .query-card .qhead {
      background: #2E4A7C;
      color: white;
      padding: 10px 16px;
      font-size: 0.88rem;
      font-weight: 600;
    }
    .query-card .qhead span {
      background: #E8A020;
      border-radius: 12px;
      padding: 1px 9px;
      margin-right: 8px;
      font-size: 0.78rem;
    }
    .query-card table { box-shadow: none; border-radius: 0; }
    .query-card thead tr { background: #4a6fa5; }

    .error {
      background: #f8d7da; color: #721c24;
      padding: 14px; border-radius: 6px; margin: 10px 0;
    }
    .empty { color: #888; font-style: italic; padding: 12px 0; }
  </style>
</head>
<body>

<header>
  <div>
    <h1>🅿 SmartPark Dashboard</h1>
    <span>Parking Management System — Database Application Layer</span>
  </div>
</header>

<nav>
  <a href="#" class="active" onclick="show('overview',this)">Overview</a>
  <a href="#" onclick="show('users',this)">Users &amp; Vehicles</a>
  <a href="#" onclick="show('facilities',this)">Facilities &amp; Spots</a>
  <a href="#" onclick="show('reservations',this)">Reservations</a>
  <a href="#" onclick="show('entryexit',this)">Entry / Exit</a>
  <a href="#" onclick="show('analytics',this)">Analytics</a>
</nav>

<main>
<?php
$conn = getConnection();

/* ── helper: run query → array ── */
function rows($conn, $sql) {
    $res = $conn->query($sql);
    if (!$res) return [];
    $out = [];
    while ($r = $res->fetch_assoc()) $out[] = $r;
    return $out;
}

/* ── counts for summary cards ── */
$counts = [
    'Users'        => rows($conn, "SELECT COUNT(*) c FROM USER")[0]['c'],
    'Vehicles'     => rows($conn, "SELECT COUNT(*) c FROM VEHICLE")[0]['c'],
    'Facilities'   => rows($conn, "SELECT COUNT(*) c FROM PARKING_FACILITY")[0]['c'],
    'Spots'        => rows($conn, "SELECT COUNT(*) c FROM PARKING_SPOT")[0]['c'],
    'Reservations' => rows($conn, "SELECT COUNT(*) c FROM RESERVATION")[0]['c'],
    'Payments'     => rows($conn, "SELECT COUNT(*) c FROM PAYMENT")[0]['c'],
];
?>

<!-- ═══════════════════ OVERVIEW ═══════════════════ -->
<div id="overview" class="section active">
  <h2>System Overview</h2>
  <div class="cards">
    <?php foreach ($counts as $label => $n): ?>
    <div class="card">
      <div class="num"><?= $n ?></div>
      <div class="lbl"><?= $label ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <h2>Recent Reservations</h2>
  <div class="table-wrap">
  <table>
    <thead><tr><th>#</th><th>User</th><th>Spot</th><th>Start</th><th>End</th><th>Status</th></tr></thead>
    <tbody>
    <?php
    $recs = rows($conn, "
        SELECT r.reservation_id, u.user_name, r.spot_id,
               r.start_time, r.end_time, r.status
        FROM RESERVATION r
        JOIN USER u ON r.user_id = u.user_id
        ORDER BY r.start_time DESC LIMIT 8
    ");
    foreach ($recs as $row):
        $cls = $row['status'] === 'Active' ? 'badge-green'
             : ($row['status'] === 'Pending' ? 'badge-yellow' : 'badge-gray');
    ?>
    <tr>
      <td><?= $row['reservation_id'] ?></td>
      <td><?= htmlspecialchars($row['user_name']) ?></td>
      <td><?= $row['spot_id'] ?></td>
      <td><?= $row['start_time'] ?></td>
      <td><?= $row['end_time'] ?></td>
      <td><span class="badge <?= $cls ?>"><?= $row['status'] ?></span></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

<!-- ═══════════════════ USERS & VEHICLES ═══════════════════ -->
<div id="users" class="section">
  <h2>Users</h2>
  <div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
    <tbody>
    <?php foreach (rows($conn, "SELECT user_id, user_name, email, phone FROM USER ORDER BY user_id") as $row): ?>
    <tr>
      <td><?= $row['user_id'] ?></td>
      <td><?= htmlspecialchars($row['user_name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= $row['phone'] ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>

  <h2>Vehicles</h2>
  <div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>License Plate</th><th>Make</th><th>Model</th><th>Owner</th></tr></thead>
    <tbody>
    <?php
    $vehs = rows($conn, "
        SELECT v.vehicle_id, v.license_plate, v.make, v.model, u.user_name
        FROM VEHICLE v JOIN USER u ON v.user_id = u.user_id ORDER BY v.vehicle_id
    ");
    foreach ($vehs as $row): ?>
    <tr>
      <td><?= $row['vehicle_id'] ?></td>
      <td><strong><?= $row['license_plate'] ?></strong></td>
      <td><?= $row['make'] ?></td>
      <td><?= $row['model'] ?></td>
      <td><?= htmlspecialchars($row['user_name']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

<!-- ═══════════════════ FACILITIES & SPOTS ═══════════════════ -->
<div id="facilities" class="section">
  <h2>Parking Facilities</h2>
  <div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Total Spots</th></tr></thead>
    <tbody>
    <?php foreach (rows($conn, "SELECT * FROM PARKING_FACILITY ORDER BY facility_id") as $row): ?>
    <tr>
      <td><?= $row['facility_id'] ?></td>
      <td><?= htmlspecialchars($row['facility_name']) ?></td>
      <td><?= htmlspecialchars($row['location']) ?></td>
      <td><?= $row['total_spots'] ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>

  <h2>Parking Spots</h2>
  <div class="table-wrap">
  <table>
    <thead><tr><th>Spot ID</th><th>Number</th><th>Floor</th><th>Status</th><th>Facility</th></tr></thead>
    <tbody>
    <?php
    $spots = rows($conn, "
        SELECT s.spot_id, s.spot_number, s.floor, s.status, f.facility_name
        FROM PARKING_SPOT s JOIN PARKING_FACILITY f ON s.facility_id = f.facility_id
        ORDER BY s.spot_id
    ");
    foreach ($spots as $row):
        $cls = $row['status'] === 'Available' ? 'badge-green' : 'badge-yellow';
    ?>
    <tr>
      <td><?= $row['spot_id'] ?></td>
      <td><?= $row['spot_number'] ?></td>
      <td><?= $row['floor'] ?></td>
      <td><span class="badge <?= $cls ?>"><?= $row['status'] ?></span></td>
      <td><?= htmlspecialchars($row['facility_name']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

<!-- ═══════════════════ RESERVATIONS ═══════════════════ -->
<div id="reservations" class="section">
  <h2>All Reservations &amp; Payments</h2>
  <div class="table-wrap">
  <table>
    <thead>
      <tr><th>Res ID</th><th>User</th><th>Spot</th><th>Start</th><th>End</th><th>Status</th><th>Amount</th><th>Method</th></tr>
    </thead>
    <tbody>
    <?php
    $recs = rows($conn, "
        SELECT r.reservation_id, u.user_name, r.spot_id,
               r.start_time, r.end_time, r.status,
               p.amount, p.method
        FROM RESERVATION r
        JOIN USER u ON r.user_id = u.user_id
        LEFT JOIN PAYMENT p ON p.reservation_id = r.reservation_id
        ORDER BY r.reservation_id
    ");
    foreach ($recs as $row):
        $scls = $row['status'] === 'Active' ? 'badge-green'
              : ($row['status'] === 'Pending' ? 'badge-yellow' : 'badge-gray');
        $mcls = $row['method'] === 'App' ? 'badge-blue' : 'badge-gray';
    ?>
    <tr>
      <td><?= $row['reservation_id'] ?></td>
      <td><?= htmlspecialchars($row['user_name']) ?></td>
      <td><?= $row['spot_id'] ?></td>
      <td><?= $row['start_time'] ?></td>
      <td><?= $row['end_time'] ?></td>
      <td><span class="badge <?= $scls ?>"><?= $row['status'] ?></span></td>
      <td><?= $row['amount'] ? '$' . number_format($row['amount'], 2) : '—' ?></td>
      <td><?= $row['method'] ? '<span class="badge ' . $mcls . '">' . $row['method'] . '</span>' : '—' ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

<!-- ═══════════════════ ENTRY / EXIT ═══════════════════ -->
<div id="entryexit" class="section">
  <h2>Entry / Exit Records</h2>
  <div class="table-wrap">
  <table>
    <thead><tr><th>Record ID</th><th>Vehicle</th><th>License Plate</th><th>Spot</th><th>Entry Time</th><th>Exit Time</th><th>Status</th></tr></thead>
    <tbody>
    <?php
    $recs = rows($conn, "
        SELECT e.record_id, v.make, v.model, v.license_plate,
               e.spot_id, e.entry_time, e.exit_time
        FROM ENTRY_EXIT e
        JOIN VEHICLE v ON e.vehicle_id = v.vehicle_id
        ORDER BY e.entry_time DESC
    ");
    foreach ($recs as $row):
        $parked = is_null($row['exit_time']);
    ?>
    <tr>
      <td><?= $row['record_id'] ?></td>
      <td><?= $row['make'] . ' ' . $row['model'] ?></td>
      <td><strong><?= $row['license_plate'] ?></strong></td>
      <td><?= $row['spot_id'] ?></td>
      <td><?= $row['entry_time'] ?></td>
      <td><?= $row['exit_time'] ?? '—' ?></td>
      <td><span class="badge <?= $parked ? 'badge-green' : 'badge-gray' ?>">
        <?= $parked ? 'Parked' : 'Exited' ?>
      </span></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
</div>

<!-- ═══════════════════ ANALYTICS ═══════════════════ -->
<div id="analytics" class="section">
  <h2>Data Analysis Queries</h2>
  <div class="analytics-grid">

    <?php
    /* ── Query 1 ── */
    $q1 = rows($conn, "
        SELECT f.facility_name, SUM(p.amount) AS total_revenue
        FROM PAYMENT p
        JOIN RESERVATION r ON p.reservation_id = r.reservation_id
        JOIN PARKING_SPOT s ON r.spot_id = s.spot_id
        JOIN PARKING_FACILITY f ON s.facility_id = f.facility_id
        GROUP BY f.facility_name
        ORDER BY total_revenue DESC
    ");
    echo '<div class="query-card"><div class="qhead"><span>Q1</span>Total Revenue by Facility</div>';
    echo '<div class="table-wrap"><table><thead><tr><th>Facility</th><th>Revenue</th></tr></thead><tbody>';
    foreach ($q1 as $r) echo "<tr><td>{$r['facility_name']}</td><td>\$" . number_format($r['total_revenue'],2) . "</td></tr>";
    echo '</tbody></table></div></div>';

    /* ── Query 2 ── */
    $q2 = rows($conn, "
        SELECT u.user_name, COUNT(r.reservation_id) AS total
        FROM USER u
        JOIN RESERVATION r ON u.user_id = r.user_id
        GROUP BY u.user_id, u.user_name
        ORDER BY total DESC
        LIMIT 3
    ");
    echo '<div class="query-card"><div class="qhead"><span>Q2</span>Top 3 Users by Reservations</div>';
    echo '<div class="table-wrap"><table><thead><tr><th>User</th><th>Reservations</th></tr></thead><tbody>';
    foreach ($q2 as $r) echo "<tr><td>{$r['user_name']}</td><td>{$r['total']}</td></tr>";
    echo '</tbody></table></div></div>';

    /* ── Query 3 ── */
    $q3 = rows($conn, "
        SELECT v.license_plate, v.make, v.model, u.user_name
        FROM ENTRY_EXIT e
        JOIN VEHICLE v ON e.vehicle_id = v.vehicle_id
        JOIN USER u ON v.user_id = u.user_id
        WHERE e.exit_time IS NULL
    ");
    echo '<div class="query-card"><div class="qhead"><span>Q3</span>Vehicles Currently Parked</div>';
    echo '<div class="table-wrap"><table><thead><tr><th>Plate</th><th>Vehicle</th><th>Owner</th></tr></thead><tbody>';
    if (empty($q3)) echo '<tr><td colspan="3" class="empty">No vehicles currently parked.</td></tr>';
    foreach ($q3 as $r) echo "<tr><td><strong>{$r['license_plate']}</strong></td><td>{$r['make']} {$r['model']}</td><td>{$r['user_name']}</td></tr>";
    echo '</tbody></table></div></div>';

    /* ── Query 4 ── */
    $q4 = rows($conn, "
        SELECT f.facility_name,
               SUM(CASE WHEN s.status = 'Available' THEN 1 ELSE 0 END) AS available,
               SUM(CASE WHEN s.status != 'Available' THEN 1 ELSE 0 END) AS occupied
        FROM PARKING_SPOT s
        JOIN PARKING_FACILITY f ON s.facility_id = f.facility_id
        GROUP BY f.facility_name
    ");
    echo '<div class="query-card"><div class="qhead"><span>Q4</span>Available vs Occupied Spots by Facility</div>';
    echo '<div class="table-wrap"><table><thead><tr><th>Facility</th><th>Available</th><th>Occupied</th></tr></thead><tbody>';
    foreach ($q4 as $r) echo "<tr><td>{$r['facility_name']}</td><td>{$r['available']}</td><td>{$r['occupied']}</td></tr>";
    echo '</tbody></table></div></div>';

    /* ── Query 5 ── */
    $q5 = rows($conn, "
        SELECT method,
               COUNT(*) AS num_payments,
               ROUND(AVG(amount), 2) AS avg_amount,
               SUM(amount) AS total
        FROM PAYMENT
        GROUP BY method
        ORDER BY total DESC
    ");
    echo '<div class="query-card"><div class="qhead"><span>Q5</span>Revenue Breakdown by Payment Method</div>';
    echo '<div class="table-wrap"><table><thead><tr><th>Method</th><th>Count</th><th>Avg</th><th>Total</th></tr></thead><tbody>';
    foreach ($q5 as $r) echo "<tr><td>{$r['method']}</td><td>{$r['num_payments']}</td><td>\${$r['avg_amount']}</td><td>\$" . number_format($r['total'],2) . "</td></tr>";
    echo '</tbody></table></div></div>';
    ?>

  </div><!-- /analytics-grid -->
</div>

</main><!-- /main -->

<script>
function show(id, el) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('nav a').forEach(a => a.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  el.classList.add('active');
  return false;
}
</script>

</body>
</html>
<?php $conn->close(); ?>
