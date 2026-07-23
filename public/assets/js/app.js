// Sidebar toggle for small screens
document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.offcanvas-sidebar-toggle');
  const sidebar = document.querySelector('.sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', (e) => {
      if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    });
  }

  // Auto-dismiss alerts
  document.querySelectorAll('.alert[data-autohide]').forEach((el) => {
    setTimeout(() => {
      el.classList.add('fade');
      setTimeout(() => el.remove(), 400);
    }, 4000);
  });
});

/**
 * Generic "add another row" helper for repeatable form sections
 * (bill items, prescription medicines). Usage:
 *   <div id="rows"> ...row template with class="row-item"... </div>
 *   <button data-repeat="rows">+ Add</button>
 */
function addRepeatRow(containerId) {
  const container = document.getElementById(containerId);
  const rows = container.querySelectorAll('.row-item');
  const last = rows[rows.length - 1];
  const clone = last.cloneNode(true);
  clone.querySelectorAll('input').forEach((input) => (input.value = ''));
  container.appendChild(clone);
}

function removeRepeatRow(btn) {
  const row = btn.closest('.row-item');
  const container = row.parentElement;
  if (container.querySelectorAll('.row-item').length > 1) {
    row.remove();
  }
}

document.addEventListener('click', function (e) {
  const addBtn = e.target.closest('[data-repeat-add]');
  if (addBtn) {
    e.preventDefault();
    addRepeatRow(addBtn.getAttribute('data-repeat-add'));
  }
  const rmBtn = e.target.closest('[data-repeat-remove]');
  if (rmBtn) {
    e.preventDefault();
    removeRepeatRow(rmBtn);
  }
});
