<?php
$pageTitle = 'Doctor Dashboard';
require_once __DIR__ . '/includes/layout_top.php';

$docId = $doctorUser['id'];
$totalAppt = (int)(db_fetch_one('SELECT COUNT(*) AS c FROM appointment WHERE doctorid = ?', 'i', [$docId])['c'] ?? 0);
$todayAppt = (int)(db_fetch_one('SELECT COUNT(*) AS c FROM appointment WHERE doctorid = ? AND date = CURDATE()', 'i', [$docId])['c'] ?? 0);
$pendingAppt = (int)(db_fetch_one("SELECT COUNT(*) AS c FROM appointment WHERE doctorid = ? AND status = 'Pending'", 'i', [$docId])['c'] ?? 0);
$confirmedAppt = (int)(db_fetch_one("SELECT COUNT(*) AS c FROM appointment WHERE doctorid = ? AND status = 'Confirmed'", 'i', [$docId])['c'] ?? 0);
$completedAppt = (int)(db_fetch_one("SELECT COUNT(*) AS c FROM appointment WHERE doctorid = ? AND status = 'Completed'", 'i', [$docId])['c'] ?? 0);
$cancelledAppt = (int)(db_fetch_one("SELECT COUNT(*) AS c FROM appointment WHERE doctorid = ? AND status = 'Cancelled'", 'i', [$docId])['c'] ?? 0);

$upcoming = db_fetch_all(
    'SELECT a.appointid, a.patientname, a.patientphone, a.date, a.time, a.status, s.name AS dept_name
     FROM appointment a
     LEFT JOIN specialize s ON a.specializeid = s.specializeid
     WHERE a.doctorid = ?
     ORDER BY a.date DESC, a.appointid DESC
     LIMIT 6',
    'i',
    [$docId]
);

$chartValues = json_encode([$confirmedAppt, $pendingAppt, $completedAppt, $cancelledAppt]);
?>
<div class="row">
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-navy">
      <div class="kpi-label">Total Appointments</div>
      <div class="kpi-value"><?= $totalAppt ?></div>
      <div class="small"><a href="appointment.php" class="text-white-50">View all &rarr;</a></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-teal">
      <div class="kpi-label">Today's Appointments</div>
      <div class="kpi-value"><?= $todayAppt ?></div>
      <div class="small"><a href="appointment.php?today=1" class="text-white-50">Today's queue &rarr;</a></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-cyan">
      <div class="kpi-label">Confirmed</div>
      <div class="kpi-value"><?= $confirmedAppt ?></div>
      <div class="small text-white-50">Ready for consultation</div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-emerald">
      <div class="kpi-label">Pending Review</div>
      <div class="kpi-value"><?= $pendingAppt ?></div>
      <div class="small text-white-50">Awaiting confirmation</div>
    </div>
  </div>
</div>

<div class="row mt-1">
  <div class="col-lg-8 mb-3">
    <div class="card">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2 px-3">
        <h3 class="card-title font-weight-bold mb-0"><i class="fas fa-calendar-check text-info mr-2"></i>My Recent Appointments</h3>
        <a href="addappointment.php" class="btn btn-sm btn-primary ml-auto"><i class="fas fa-plus mr-1"></i> New Appointment</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-sm mb-0">
            <thead>
              <tr>
                <th>Patient</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($upcoming)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No appointments assigned yet.</td></tr>
              <?php else: ?>
                <?php foreach ($upcoming as $row): ?>
                  <?php
                    $st = $row['status'] ?: 'Pending';
                    $badge = $st === 'Confirmed' ? 'portal-badge-active' : ($st === 'Cancelled' ? 'portal-badge-inactive' : 'portal-badge-pending');
                  ?>
                  <tr>
                    <td class="font-weight-semibold"><?= e($row['patientname']) ?></td>
                    <td><?= e($row['patientphone']) ?></td>
                    <td><?= e($row['dept_name'] ?? '—') ?></td>
                    <td class="text-nowrap"><?= e($row['date']) ?></td>
                    <td class="text-nowrap"><?= e($row['time']) ?></td>
                    <td><span class="portal-badge <?= $badge ?>"><?= e($st) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4 mb-3">
    <div class="card">
      <div class="card-header bg-white border-bottom py-2 px-3">
        <h3 class="card-title font-weight-bold mb-0"><i class="fas fa-chart-pie text-info mr-2"></i>Schedule Breakdown</h3>
      </div>
      <div class="card-body">
        <?php if ($totalAppt === 0): ?>
          <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height:300px;">
            <i class="fas fa-calendar-times fa-2x mb-2 text-info"></i>
            <p class="mb-0">No appointments to chart yet.</p>
          </div>
        <?php else: ?>
          <div class="chart-box">
            <canvas id="docStatusChart"></canvas>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php
$extraScripts = <<<HTML
<script>
$(function () {
  var ctx = document.getElementById('docStatusChart');
  if (ctx && typeof Chart !== 'undefined') {
    new Chart(ctx.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Confirmed', 'Pending', 'Completed', 'Cancelled'],
        datasets: [{
          data: {$chartValues},
          backgroundColor: ['#0D9488', '#F59E0B', '#0B1F3A', '#EF4444'],
          borderWidth: 2,
          borderColor: '#FFFFFF'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutoutPercentage: 64,
        legend: {
          position: 'bottom',
          labels: { boxWidth: 12, padding: 14, fontColor: '#475569' }
        },
        tooltips: {
          backgroundColor: '#0B1F3A',
          cornerRadius: 8
        }
      }
    });
  }
});
</script>
HTML;
require_once __DIR__ . '/includes/layout_bottom.php';
?>
