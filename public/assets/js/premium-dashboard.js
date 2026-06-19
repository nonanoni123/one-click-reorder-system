/**
 * Premium Dashboard — Sidebar toggle and modal delete confirmation (vanilla JS, no dependencies)
 * Bootstrap 5 Modal API is available via bootstrap.bundle.min.js loaded before this script.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        // --- Sidebar toggle ---
        var sidebar = document.getElementById('appSidebar');
        var backdrop = document.getElementById('sidebarBackdrop');
        var toggle = document.getElementById('sidebarToggle');

        if (sidebar && toggle && backdrop) {
            function openSidebar() {
                sidebar.classList.add('open');
                backdrop.classList.add('open');
                sidebar.setAttribute('aria-hidden', 'false');
                toggle.setAttribute('aria-expanded', 'true');
            }

            function closeSidebar() {
                sidebar.classList.remove('open');
                backdrop.classList.remove('open');
                sidebar.setAttribute('aria-hidden', 'true');
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function () {
                sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
            });

            backdrop.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) { closeSidebar(); }
            });
        }

        // --- Modal delete confirmation ---
        var modalEl = document.getElementById('customDeleteModal');
        var confirmBtn = document.getElementById('confirmDeleteBtn');

        if (!modalEl || !confirmBtn) { return; }

        var deleteModal = new bootstrap.Modal(modalEl);
        var pendingForm = null;

        // Intercept every form with a data-confirm attribute
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.dataset.confirm) { return; }

            e.preventDefault();
            pendingForm = form;

            document.getElementById('deleteModalMessage').textContent = form.dataset.confirm;
            deleteModal.show();
        });

        // Submit the stored form when the user confirms
        confirmBtn.addEventListener('click', function () {
            deleteModal.hide();
            if (pendingForm) {
                pendingForm.submit();
                pendingForm = null;
            }
        });

        // Clear stored form if modal is dismissed without confirming
        modalEl.addEventListener('hidden.bs.modal', function () {
            pendingForm = null;
        });

        // --- Confirm Reorder Modal ---
        var confirmModal = document.getElementById('confirmModal');
        if (confirmModal) {
            confirmModal.addEventListener('show.bs.modal', function (e) {
                var btn = e.relatedTarget;
                document.getElementById('confirmForm').action = btn.dataset.action;
                document.getElementById('confirmProductName').textContent = btn.dataset.product;
                document.getElementById('modal_quantity').value = '';
            });
        }
    });
})();
