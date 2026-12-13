document.addEventListener('DOMContentLoaded', () => {
  // Sticky header shadow on scroll
  const header = document.querySelector('.mc-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Mobile slide-out drawer
  const burger = document.getElementById('mcBurger');
  const drawer = document.getElementById('mcDrawer');
  const backdrop = document.getElementById('mcDrawerBackdrop');
  const drawerClose = document.getElementById('mcDrawerClose');

  function toggleDrawer(open) {
    if (!drawer || !backdrop) return;
    drawer.classList.toggle('open', open);
    backdrop.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  }

  if (burger) burger.addEventListener('click', () => toggleDrawer(true));
  if (drawerClose) drawerClose.addEventListener('click', () => toggleDrawer(false));
  if (backdrop) backdrop.addEventListener('click', () => toggleDrawer(false));

  // Appointment Booking Modal
  const modal = document.getElementById('mcBookingModal');
  const modalClose = document.getElementById('mcModalClose');
  const openBtns = document.querySelectorAll('[data-open-booking]');
  const deptSelect = document.getElementById('bookingSpecialize');
  const docSelect = document.getElementById('bookingDoctor');

  function filterDoctorsByDept(selectedDeptId, preselectDoctorId = '') {
    if (!docSelect) return;
    const options = Array.from(docSelect.options);
    let firstVisible = '';

    options.forEach((opt) => {
      if (!opt.value) return;
      const optDept = opt.getAttribute('data-specialize') || '';
      const visible = !selectedDeptId || optDept === selectedDeptId;
      opt.hidden = !visible;
      opt.disabled = !visible;
      if (visible && !firstVisible) {
        firstVisible = opt.value;
      }
    });

    if (preselectDoctorId) {
      docSelect.value = preselectDoctorId;
    } else if (docSelect.selectedOptions[0] && docSelect.selectedOptions[0].disabled) {
      docSelect.value = '';
    }
  }

  if (deptSelect && docSelect) {
    deptSelect.addEventListener('change', () => {
      filterDoctorsByDept(deptSelect.value);
    });

    docSelect.addEventListener('change', () => {
      const selected = docSelect.selectedOptions[0];
      const spec = selected ? selected.getAttribute('data-specialize') : '';
      if (spec && deptSelect.value !== spec) {
        deptSelect.value = spec;
      }
    });
  }

  function openBookingModal(doctorId = '', deptId = '') {
    if (!modal) return;
    toggleDrawer(false);
    if (deptSelect && deptId) {
      deptSelect.value = deptId;
    }
    filterDoctorsByDept(deptSelect ? deptSelect.value : '', doctorId);
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeBookingModal() {
    if (!modal) return;
    modal.classList.remove('open');
    document.body.style.overflow = '';
  }

  openBtns.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const doctorId = btn.getAttribute('data-doctor-id') || '';
      const deptId = btn.getAttribute('data-dept-id') || '';
      openBookingModal(doctorId, deptId);
    });
  });

  if (modalClose) modalClose.addEventListener('click', closeBookingModal);
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeBookingModal();
    });
  }

  // Toast auto-dismiss
  const toast = document.getElementById('mcToast');
  if (toast) {
    setTimeout(() => {
      toast.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(10px)';
      setTimeout(() => toast.remove(), 400);
    }, 4500);
  }
});
