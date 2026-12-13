      </div>
    </section>
  </div>
  <footer class="main-footer text-sm">
    <strong>MedCare Clinic Admin</strong> &mdash; Online Doctor Appointment System
  </footer>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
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
  if (typeof bsCustomFileInput !== 'undefined') {
    bsCustomFileInput.init();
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
