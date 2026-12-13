<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/includes/layout_top.php';

$stats = [
    'doctors' => (int)(db_fetch_one('SELECT COUNT(*) AS c FROM doctor')['c'] ?? 0),
    'patients' => (int)(db_fetch_one('SELECT COUNT(*) AS c FROM patient')['c'] ?? 0),
    'today_appointments' => (int)(db_fetch_one('SELECT COUNT(*) AS c FROM appointment WHERE date = CURDATE()')['c'] ?? 0),
    'total_appointments' => (int)(db_fetch_one('SELECT COUNT(*) AS c FROM appointment')['c'] ?? 0),
    'hospitals' => (int)(db_fetch_one('SELECT COUNT(*) AS c FROM hospital')['c'] ?? 0),
    'departments' => (int)(db_fetch_one('SELECT COUNT(*) AS c FROM specialize')['c'] ?? 0),
];

$recentAppointments = db_fetch_all(
    'SELECT a.appointid, a.patientname, a.patientphone, a.date, a.time, a.status,
            d.name AS doctor_name, s.name AS dept_name
     FROM appointment a
     LEFT JOIN doctor d ON a.doctorid = d.doctorid
     LEFT JOIN specialize s ON a.specializeid = s.specializeid
     ORDER BY a.appointid DESC
     LIMIT 6'
);

$deptCounts = db_fetch_all(
    'SELECT s.name AS dept_name, COUNT(a.appointid) AS total
     FROM specialize s
     LEFT JOIN appointment a ON a.specializeid = s.specializeid
     GROUP BY s.specializeid, s.name
     ORDER BY total DESC, s.name ASC'
);

$chartLabels = json_encode(array_column($deptCounts, 'dept_name'));
$chartValues = json_encode(array_map('intval', array_column($deptCounts, 'total')));
$maxChartVal = max(3, (int)max(array_merge([0], array_column($deptCounts, 'total'))) + 1);
?>

<div class="row">
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-navy">
      <div class="kpi-label">Doctors</div>
      <div class="kpi-value"><?= e($stats['doctors']) ?></div>
      <div class="small"><a href="doctor.php" class="text-white-50">Manage doctors &rarr;</a></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-teal">
      <div class="kpi-label">Registered Patients</div>
      <div class="kpi-value"><?= e($stats['patients']) ?></div>
      <div class="small"><a href="patient.php" class="text-white-50">Manage patients &rarr;</a></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-cyan">
      <div class="kpi-label">Today / Total Appointments</div>
      <div class="kpi-value"><?= e($stats['today_appointments']) ?> <span class="h5 font-weight-normal">/ <?= e($stats['total_appointments']) ?></span></div>
      <div class="small"><a href="appointment.php" class="text-white-50">View schedule &rarr;</a></div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-lg-3 mb-3">
    <div class="portal-kpi-card portal-kpi-emerald">
      <div class="kpi-label">Hospitals &amp; Departments</div>
      <div class="kpi-value"><?= e($stats['hospitals']) ?> <span class="h5 font-weight-normal">/ <?= e($stats['departments']) ?></span></div>
      <div class="small"><a href="hospital.php" class="text-white-50">View facilities &rarr;</a></div>
    </div>
  </div>
</div>

<div class="row mt-1">
  <div class="col-lg-7 mb-3">
    <div class="card">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-2 px-3">
        <h3 class="card-title font-weight-bold mb-0"><i class="fas fa-calendar-alt text-info mr-2"></i>Recent Appointments</h3>
        <a href="appointment.php" class="btn btn-sm btn-primary ml-auto">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-sm mb-0">
            <thead>
              <tr>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Department</th>
                <th>Date &amp; Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($recentAppointments)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No appointments recorded yet.</td></tr>
              <?php else: ?>
                <?php foreach ($recentAppointments as $row): ?>
                  <?php
                    $st = $row['status'] ?: 'Pending';
                    $badge = $st === 'Confirmed' ? 'portal-badge-active' : ($st === 'Cancelled' ? 'portal-badge-inactive' : 'portal-badge-pending');
                  ?>
                  <tr>
                    <td>
                      <div class="font-weight-semibold"><?= e($row['patientname']) ?></div>
                      <small class="text-muted"><?= e($row['patientphone']) ?></small>
                    </td>
                    <td><?= e($row['doctor_name'] ?? 'Unassigned') ?></td>
                    <td><?= e($row['dept_name'] ?? 'General') ?></td>
                    <td class="text-nowrap">
                      <div><?= e($row['date']) ?></div>
                      <small class="text-muted"><?= e($row['time']) ?></small>
                    </td>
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

  <div class="col-lg-5 mb-3">
    <div class="card">
      <div class="card-header bg-white border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold mb-0"><i class="fas fa-chart-bar text-info mr-2"></i>Appointments by Department</h3>
      </div>
      <div class="card-body">
        <div class="chart-box">
          <canvas id="deptChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$extraScripts = <<<HTML
<script>
$(function () {
  var ctx = document.getElementById('deptChart');
  if (ctx && typeof Chart !== 'undefined') {
    new Chart(ctx.getContext('2d'), {
      type: 'bar',
      data: {
        labels: {$chartLabels},
        datasets: [{
          label: 'Appointments',
          data: {$chartValues},
          backgroundColor: [
            '#0D9488',
            '#0B1F3A',
            '#06B6D4',
            '#0F766E',
            '#0284C7',
            '#10B981'
          ],
          borderWidth: 0,
          barPercentage: 0.58,
          maxBarThickness: 38
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: { display: false },
        tooltips: {
          backgroundColor: '#0B1F3A',
          cornerRadius: 8,
          displayColors: false
        },
        scales: {
          xAxes: [{
            gridLines: { display: false },
            ticks: { fontColor: '#475569', fontSize: 11 }
          }],
          yAxes: [{
            gridLines: { color: '#E2E8F0', zeroLineColor: '#CBD5E1' },
            ticks: {
              beginAtZero: true,
              stepSize: 1,
              suggestedMax: {$maxChartVal},
              fontColor: '#475569',
              fontSize: 11
            }
          }]
        }
      }
    });
  }
});
</script>
HTML;
require_once __DIR__ . '/includes/layout_bottom.php';
?>
