document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // MODAL
    // =====================================

    window.openModal = function (id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeModal = function (id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('show');

            if (!document.querySelector('.modal-overlay.show')) {
                document.body.style.overflow = '';
            }
        }
    };

    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    });

    // Tutup modal dengan Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.show').forEach(modal => {
                modal.classList.remove('show');
            });

            document.body.style.overflow = '';
        }
    });


    // =====================================
    // DROPDOWN
    // =====================================

    window.toggleDropdown = function (id) {
        const dropdown = document.getElementById(id);

        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu.id !== id) {
                menu.classList.remove('show');
            }
        });

        if (dropdown) {
            dropdown.classList.toggle('show');
        }
    };

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });


    // =====================================
    // FOLDER
    // =====================================

    window.openFolder = function (id) {
        const folder = document.getElementById(id);

        if (folder) {
            folder.classList.toggle('show');
        }
    };


    // =====================================
    // CUSTOM FILE UPLOAD
    // =====================================

    document.querySelectorAll('.upload-form').forEach(form => {

        const input = form.querySelector('input[type="file"]');
        const label = form.querySelector('label[for]');

        if (!input) return;

        // Buat tempat menampilkan nama file
        let fileDisplay = form.querySelector('.selected-files');

        if (!fileDisplay) {
            fileDisplay = document.createElement('span');
            fileDisplay.className = 'selected-files';
            input.insertAdjacentElement('afterend', fileDisplay);
        }

        // Buat petunjuk drag and drop
        if (!form.querySelector('.upload-hint')) {
            const hint = document.createElement('span');
            hint.className = 'upload-hint';
            hint.textContent = 'Atau tarik file dan letakkan di area ini.';
            form.appendChild(hint);
        }

        function updateFileDisplay() {
            const files = Array.from(input.files || []);

            if (files.length === 0) {
                fileDisplay.innerHTML =
                    '<i class="fa-regular fa-file"></i> Belum ada file dipilih';

                fileDisplay.classList.remove('has-files');
                return;
            }

            fileDisplay.classList.add('has-files');

            const names = files.map(file => file.name);

            let content = `
                <i class="fa-solid fa-circle-check"></i>
                ${files.length} file dipilih:
                ${names.join(', ')}
            `;

            fileDisplay.textContent = '';
            const icon = document.createElement('i');
            icon.className = 'fa-solid fa-circle-check';

            fileDisplay.appendChild(icon);
            fileDisplay.appendChild(document.createTextNode(
                ` ${files.length} file dipilih: ${names.join(', ')}`
            ));
        }

        input.addEventListener('change', updateFileDisplay);

        updateFileDisplay();

        // Drag and drop
        form.addEventListener('dragover', function (event) {
            event.preventDefault();
            form.classList.add('drag-over');
        });

        form.addEventListener('dragleave', function (event) {
            if (!form.contains(event.relatedTarget)) {
                form.classList.remove('drag-over');
            }
        });

        form.addEventListener('drop', function (event) {
            event.preventDefault();
            form.classList.remove('drag-over');

            const droppedFiles = event.dataTransfer.files;

            if (droppedFiles.length > 0) {
                const transfer = new DataTransfer();

                Array.from(droppedFiles).forEach(file => {
                    transfer.items.add(file);
                });

                input.files = transfer.files;

                input.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
            }
        });

    });


    // =====================================
    // KONFIRMASI FORM
    // =====================================

    document.querySelectorAll('form[onsubmit]').forEach(form => {
        // Konfirmasi tetap menggunakan atribut onsubmit
        // yang sudah ditulis pada Blade.
    });

});

// Show / Hide Password
document.addEventListener('click', function (event) {
    const toggle = event.target.closest('[data-toggle-password]');

    if (!toggle) return;

    const inputId = toggle.dataset.togglePassword;
    const input = document.getElementById(inputId);

    if (!input) return;

    const isPassword = input.type === 'password';

    input.type = isPassword ? 'text' : 'password';

    toggle.classList.toggle('active', isPassword);

    toggle.setAttribute(
        'aria-label',
        isPassword ? 'Sembunyikan password' : 'Tampilkan password'
    );
});