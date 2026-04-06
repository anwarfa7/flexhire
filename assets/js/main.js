// FlexHire Main JS

// Modal
function openModal(id) {
  document.getElementById(id).classList.add('active');
}
function closeModal(id) {
  document.getElementById(id).classList.remove('active');
}

// Close modal on overlay click
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('active');
  }
});

// Close modal on ESC
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.active').forEach(m => m.classList.remove('active'));
  }
});

// Alert auto-dismiss
document.querySelectorAll('.alert').forEach(function(alert) {
  setTimeout(() => { alert.style.opacity = '0'; alert.style.transition = 'opacity 0.4s'; setTimeout(() => alert.remove(), 400); }, 4000);
});

// Mobile sidebar toggle
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.querySelector('.sidebar');
if (sidebarToggle && sidebar) {
  sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
}

// Confirm delete
function confirmDelete(form, msg) {
  if (confirm(msg || 'Are you sure?')) form.submit();
  return false;
}
