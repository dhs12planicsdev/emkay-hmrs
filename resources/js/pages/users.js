'use strict';

$(document).ready(function() {
    const filterForm = $('#filterForm');
    const usersTableContainer = $('#usersTableContainer');
    let filterTimeout;
    let isInitialLoad = true;

    function fetchUsers(resetPage = false) {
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
        const fetchUrl = filterForm.data('fetch-url') || '/users/fetch';
        
        $.ajax({
            url: fetchUrl,
            type: 'GET',
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend: function() {
                usersTableContainer.html('<div class="text-center p-4"><div class="spinner-border" role="status"></div></div>');
            },
            success: function(response) {
                if (response.status === 'success') {
                    usersTableContainer.html(response.html);
                    initializeDeleteButtons();
                    initializePagination();
                } else {
                    usersTableContainer.html('<div class="alert alert-danger">Error loading users</div>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading users:', error);
                console.error('Response:', xhr.responseText);
                usersTableContainer.html('<div class="alert alert-danger">Error loading users. Please refresh the page.</div>');
            }
        });
    }

    $('#roleFilter, #statusFilter, #perPageFilter').on('change', function() {
        if (!isInitialLoad) {
            fetchUsers(true);
        }
    });

    $('#searchInput').on('keyup', function() {
        if (!isInitialLoad) {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(function() {
                fetchUsers(true);
            }, 500);
        }
    });
    
    setTimeout(function() {
        isInitialLoad = false;
    }, 1000);

    function initializeDeleteButtons() {
        $('.delete-user-form').off('submit').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const userName = form.data('user-name');

            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to delete this user?',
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

                fetchUsers(false);
            }
        });
    }

    $('#resetFilters').on('click', function() {
        $('#searchInput').val('');
        $('#roleFilter').val('all');
        $('#statusFilter').val('all');
        $('#perPageFilter').val('10');

        filterForm.find('input[name="page"]').remove();
        
        fetchUsers(true);
    });

    initializeDeleteButtons();
    initializePagination();
});
