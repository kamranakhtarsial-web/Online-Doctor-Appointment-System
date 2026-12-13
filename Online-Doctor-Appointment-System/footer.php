<footer class="mc-footer">
  <div class="container">
    <div class="mc-footer-grid">
      <div>
        <div class="mc-brand" style="color:#ffffff;margin-bottom:14px;max-width:none;">
          <img src="admin/uploads/setting/<?= e($logoFile ?? ($siteSetting['logo'] ?: 'medcare-logo.png')) ?>?v=<?= (int)($logoVer ?? @filemtime(__DIR__ . '/admin/uploads/setting/' . ($siteSetting['logo'] ?: 'medcare-logo.png'))) ?>" alt="<?= e($siteSetting['name']) ?>" style="border:1px solid rgba(255,255,255,0.22);">
          <span><?= e($siteSetting['name']) ?></span>
        </div>
        <p style="color:rgba(255,255,255,0.75);font-size:0.93rem;max-width:340px;">
          Modern online appointment scheduling connecting patients with board-certified specialists across trusted medical centers.
        </p>
        <div class="d-flex mt-3" style="gap:12px;">
          <a href="<?= e($siteSetting['facebook'] ?: '#') ?>" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
          <a href="<?= e($siteSetting['linkdin'] ?: '#') ?>" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
          <a href="<?= e($siteSetting['insta'] ?: '#') ?>" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
        </div>
      </div>

      <div>
        <h4>Departments</h4>
        <ul>
          <?php foreach ($headerDepts as $dept): ?>
            <li><a href="Doctors.php?dept=<?= (int)$dept['specializeid'] ?>"><?= e($dept['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="Doctors.php">Find a Doctor</a></li>
          <li><a href="Department.php">Departments</a></li>
          <li><a href="blog.php">Health Blog</a></li>
          <li><a href="patient/register.php">Patient Registration</a></li>
          <li><a href="login.php">Patient / Doctor Login</a></li>
          <li><a href="admin/index.php">Admin Console</a></li>
        </ul>
      </div>

      <div>
        <h4>Contact Clinic</h4>
        <ul>
          <li><i class="fa fa-map-marker mr-2"></i><?= e($siteSetting['address']) ?></li>
          <li><i class="fa fa-phone mr-2"></i><?= e($siteSetting['phone']) ?></li>
          <li><i class="fa fa-envelope mr-2"></i><?= e($siteSetting['email']) ?></li>
        </ul>
      </div>
    </div>

    <div class="mc-footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e($siteSetting['name']) ?>. All rights reserved.</span>
      <span>Online Doctor Appointment System</span>
    </div>
  </div>
</footer>

<div id="mcBookingModal" class="mc-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="bookingModalTitle">
  <div class="mc-modal">
    <div class="mc-modal-header">
      <h3 id="bookingModalTitle"><i class="fa fa-calendar-check-o mr-2"></i>Book an Appointment</h3>
      <button type="button" id="mcModalClose" class="mc-modal-close" aria-label="Close modal"><i class="fa fa-times"></i></button>
    </div>
    <div class="mc-modal-body">
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="book_appointment_submit" value="1">
        <div class="mc-form-grid-2">
          <div class="mc-field">
            <label for="bookingSpecialize">Department</label>
            <select id="bookingSpecialize" name="specialize" class="mc-select">
              <option value="">All Departments</option>
              <?php foreach ($headerDepts as $dept): ?>
                <option value="<?= (int)$dept['specializeid'] ?>"><?= e($dept['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mc-field">
            <label for="bookingDoctor">Doctor *</label>
            <select id="bookingDoctor" name="doctor" class="mc-select" required>
              <option value="">Select Doctor</option>
              <?php foreach ($headerDoctors as $doc): ?>
                <option value="<?= (int)$doc['doctorid'] ?>" data-specialize="<?= (int)$doc['specializeid'] ?>"><?= e($doc['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mc-field">
            <label for="bookingDate">Preferred Date *</label>
            <input id="bookingDate" type="date" name="date" class="mc-input" min="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mc-field">
            <label for="bookingTime">Preferred Time *</label>
            <select id="bookingTime" name="time" class="mc-select" required>
              <option value="">Select Time Slot</option>
              <option value="09:30 AM">09:30 AM</option>
              <option value="11:00 AM">11:00 AM</option>
              <option value="02:00 PM">02:00 PM</option>
              <option value="04:30 PM">04:30 PM</option>
              <option value="06:00 PM">06:00 PM</option>
            </select>
          </div>
          <div class="mc-field">
            <label for="bookingName">Patient Full Name *</label>
            <input id="bookingName" type="text" name="name" class="mc-input" placeholder="Enter your name" value="<?= e($_SESSION['patient_name'] ?? '') ?>" required>
          </div>
          <div class="mc-field">
            <label for="bookingPhone">Phone Number *</label>
            <input id="bookingPhone" type="text" name="phone" class="mc-input" placeholder="+92 300 0000000" value="<?= e($_SESSION['patient_phone'] ?? '') ?>" required>
          </div>
        </div>
        <button type="submit" class="mc-btn mc-btn-primary" style="width:100%;margin-top:20px;">
          <i class="fa fa-check"></i> Confirm Appointment Request
        </button>
      </form>
    </div>
  </div>
</div>

<?php if (!empty($flash)): ?>
  <div id="mcToast" class="mc-toast mc-toast-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="status">
    <i class="fa <?= $flash['type'] === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
    <span><?= e($flash['message']) ?></span>
  </div>
<?php endif; ?>

<script src="js/app-ui.js"></script>
</body>
</html>
