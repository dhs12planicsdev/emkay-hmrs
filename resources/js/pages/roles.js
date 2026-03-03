$(document).ready(function() {
    const filterForm = $('#filterForm');
    const rolesTableContainer = $('#rolesTableContainer');
    let filterTimeout;

    function fetchRoles(resetPage = false) {
        let pageInput = filterForm.find('input[name="page"]');
        
        if (resetPage) {
            if (pageInput.length) {
                pageInput.val('1');
            } else {
                filterForm.append('<input type="hidden" name="page" value="1">');
            }
        } else {
            if (!pageInput.length) {
                filterForm.append('<input type="hidden" name="page" value="1">');
            }
        }
        
        const formData = filterForm.serialize();
        const fetchUrl = filterForm.data('fetch-url') || '/roles/fetch';
        
        $.ajax({
            url: fetchUrl,
            type: 'GET',
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend: function() {
                rolesTableContainer.html('<div class="text-center p-4"><div class="spinner-border" role="status"></div></div>');
            },
            success: function(response) {
                if (response.status === 'success') {
                    rolesTableContainer.html(response.html);
                    initializeDeleteButtons();
                    initializePagination();
                } else {
                    rolesTableContainer.html('<div class="alert alert-danger">Error loading roles</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading roles:', error);
                console.error('Response:', xhr.responseText);
                rolesTableContainer.html('<div class="alert alert-danger">Error loading roles.</div>');
            }
        });
    }

    $('#statusFilter, #perPageFilter').on('change', function() {
        fetchRoles(true);
    });

    $('#searchInput').on('keyup', function() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(function() {
            fetchRoles(true);
        }, 500);
    });

    function initializeDeleteButtons() {
        $('.delete-role-form').off('submit').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const roleName = form.data('role-name');

            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to delete this role?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.off('submit').submit();
                }
            });
        });
    }

    function initializePagination() {
        $(document).off('click', '.pagination-link').on('click', '.pagination-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) {
                let pageInput = filterForm.find('input[name="page"]');
                if (pageInput.length) {
                    pageInput.val(page);
                } else {
                    filterForm.append('<input type="hidden" name="page" value="' + page + '">');
                }

                fetchRoles(false);
            }
        });
    }

    $('#resetFilters').on('click', function() {
        $('#searchInput').val('');
        $('#statusFilter').val('all');
        $('#perPageFilter').val('10');

        filterForm.find('input[name="page"]').remove();

        fetchRoles(true);
    });

    initializeDeleteButtons();
    initializePagination();
});

document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.permission-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            document.querySelectorAll('.module-checkbox').forEach(cb => {
                cb.checked = this.checked;
            });
        });
    }

    document.querySelectorAll('.module-checkbox').forEach(moduleCheckbox => {
        moduleCheckbox.addEventListener('change', function() {
            const module = this.dataset.module;
            const modulePermissions = document.querySelectorAll('.module-' + module);
            modulePermissions.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectAll();
        });
    });

    document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAll();
            updateModuleCheckbox(this);
        });
    });

    function updateSelectAll() {
        const selectAllCheckbox = document.getElementById('selectAll');
        if (selectAllCheckbox) {
            const allChecked = Array.from(document.querySelectorAll('.permission-checkbox'))
                .every(cb => cb.checked);
            selectAllCheckbox.checked = allChecked;
        }
    }

    function updateModuleCheckbox(permissionCheckbox) {
        const moduleClass = Array.from(permissionCheckbox.classList).find(cls => cls.startsWith('module-'));
        if (moduleClass) {
            const module = moduleClass.replace('module-', '');
            const modulePermissions = document.querySelectorAll('.module-' + module);
            const allModuleChecked = Array.from(modulePermissions).every(cb => cb.checked);
            const moduleCheckbox = document.getElementById('module_' + module);
            if (moduleCheckbox) {
                moduleCheckbox.checked = allModuleChecked;
            }
        }
    }

    const allChecked = Array.from(document.querySelectorAll('.permission-checkbox'))
        .every(cb => cb.checked);
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = allChecked;
    }
    
    document.querySelectorAll('.module-checkbox').forEach(moduleCheckbox => {
        const module = moduleCheckbox.dataset.module;
        const modulePermissions = document.querySelectorAll('.module-' + module);
        const allModuleChecked = Array.from(modulePermissions).every(cb => cb.checked);
        moduleCheckbox.checked = allModuleChecked;
    });
});
