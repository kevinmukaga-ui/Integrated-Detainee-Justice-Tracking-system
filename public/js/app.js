/**
 * IDJTS - Integrated Detainee Justice Tracking System (Luzira Prison)
 * Pure Vanilla JavaScript Client Logic (Zero external dependencies)
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-dismiss flash alerts after 6 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 6000);
    });

    // 2. Generic Modal Open/Close handlers
    window.openModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
        }
    };

    window.closeModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
        }
    };

    // Close modal on overlay click
    document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });
    });

    // 3. Tab Navigation
    const tabButtons = document.querySelectorAll('[data-tab-target]');
    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-tab-target');
            const parent = btn.closest('.tabs-container') || document;

            parent.querySelectorAll('[data-tab-target]').forEach(b => b.classList.remove('active'));
            parent.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));

            btn.classList.add('active');
            const targetPane = document.getElementById(targetId);
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });

    // 4. Quick Table Search Filter (Client-Side)
    const quickSearchInputs = document.querySelectorAll('[data-table-filter]');
    quickSearchInputs.forEach(function (input) {
        input.addEventListener('keyup', function () {
            const tableId = input.getAttribute('data-table-filter');
            const query = input.value.toLowerCase();
            const table = document.getElementById(tableId);

            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(function (row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.indexOf(query) > -1 ? '' : 'none';
                });
            }
        });
    });

    // 5. Responsive Sidebar Drawer for Small/Tablet Screens
    window.toggleSidebar = function (force) {
        const shell = document.querySelector('.app-shell');
        if (!shell) return;
        if (typeof force === 'boolean') {
            if (force) {
                shell.classList.add('sidebar-open');
            } else {
                shell.classList.remove('sidebar-open');
            }
        } else {
            shell.classList.toggle('sidebar-open');
        }
    };

    // Close mobile drawer on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.toggleSidebar(false);
        }
    });

    // Auto-close mobile drawer when resizing back to desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) {
            window.toggleSidebar(false);
        }
    });
});
