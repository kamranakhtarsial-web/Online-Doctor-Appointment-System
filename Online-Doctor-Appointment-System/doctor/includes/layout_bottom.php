      </div>
    </section>
  </div>
  <footer class="main-footer text-sm">
    <strong>MedCare Doctor Portal</strong> &mdash; Online Doctor Appointment System
  </footer>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/chart.js/Chart.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script>
$(function () {
  if ($('#dataTable').length) {
    $('#dataTable').DataTable({
      responsive: true,
      lengthChange: true,
      autoWidth: false,
      pageLength: 10
    });
  }
  const toast = document.getElementById('portalToast');
  if (toast) {
    setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 350); }, 4000);
  }
});
</script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
