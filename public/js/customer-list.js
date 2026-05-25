// Customer List Management
class CustomerList {
    constructor() {
        this.table = null;
        this.apiUrl = 'https://kho.kimdopharma.com/api';
        this.init();
    }

    init() {
        this.initDataTable();
        this.bindEvents();
    }

    initDataTable() {
        const self = this;
        
        this.table = $('#customerTable').DataTable({
            processing: true,
            serverSide: true,
            orderCellsTop: true,
            fixedHeader: true,
            ajax: {
                url: this.apiUrl + '/customers/list',
                data: function(d) {
                    // Lấy giá trị từ các ô search
                    const searchCode = $('#search_code').val();
                    const searchName = $('#search_name').val();
                    const searchContact = $('#search_contact').val();
                    const searchAddress = $('#search_address').val();
                    const searchWarehouse = $('#search_warehouse').val();
                    const searchStatus = $('#search_status').val();
                    
                    // Convert DataTables params to API params
                    return {
                        page: Math.floor(d.start / d.length) + 1,
                        per_page: d.length,
                        search: d.search.value,
                        search_code: searchCode,
                        search_name: searchName,
                        search_contact: searchContact,
                        search_address: searchAddress,
                        search_warehouse: searchWarehouse,
                        search_status: searchStatus
                    };
                },
                dataSrc: function(json) {
                    if (json.status === 'success') {
                        json.recordsTotal = json.items.total;
                        json.recordsFiltered = json.items.total;
                        return json.items.data || [];
                    }
                    return [];
                },
                error: function(xhr, error, code) {
                    console.error('DataTables Ajax Error:', error);
                    alert('Không thể tải dữ liệu. Vui lòng thử lại!');
                }
            },
            columns: [
                {
                    data: 'code',
                    name: 'code',
                    render: function(data) {
                        return `<strong>${data || 'N/A'}</strong>`;
                    }
                },
                {
                    data: null,
                    name: 'name',
                    render: function(data) {
                        let html = '<div class="customer-info">';
                        html += `<strong>${data.name || 'Chưa cập nhật'}</strong>`;
                        if (data.tax_number) {
                            html += `<br><small class="text-muted">MST: ${data.tax_number}</small>`;
                        }
                        if (data.contact) {
                            html += `<br><small class="text-muted">Liên hệ: ${data.contact}</small>`;
                        }
                        html += '</div>';
                        return html;
                    }
                },
                {
                    data: null,
                    name: 'contact',
                    render: function(data) {
                        let html = '<div class="contact-info">';
                        if (data.phone) {
                            html += `<i class="fas fa-phone"></i> ${data.phone}<br>`;
                        }
                        if (data.email) {
                            html += `<i class="fas fa-envelope"></i> ${data.email}`;
                        }
                        if (!data.phone && !data.email) {
                            html += '<span class="text-muted">Chưa có</span>';
                        }
                        html += '</div>';
                        return html;
                    }
                },
                {
                    data: 'address',
                    name: 'address',
                    render: function(data) {
                        return data ? `<small>${data}</small>` : '<span class="text-muted">Chưa có</span>';
                    }
                },
                {
                    data: 'warehouse_id',
                    name: 'warehouse_id',
                    render: function(data) {
                        return self.getWarehouseBadge(data);
                    }
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data) {
                        if (data == '1') {
                            return '<span class="badge bg-success">Hoạt động</span>';
                        } else {
                            return '<span class="badge bg-danger">Ngừng</span>';
                        }
                    }
                },
                {
                    data: null,
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        const name = (data.name || 'N/A').replace(/'/g, "\\'");
                        const code = (data.code || 'N/A').replace(/'/g, "\\'");
                        const hasAccount = data.user_id ? true : false;
                        const accountStatus = data.account_status || 1;
                        
                        let buttons = `
                            <div class="btn-group" role="group">
                                <button onclick="customerList.viewCustomer(${data.id})" 
                                   class="action-btn btn btn-sm btn-outline-info" 
                                   title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </button>`;
                        
                        if (hasAccount) {
                            if (accountStatus == 1) {
                                buttons += `
                                <button onclick="customerList.toggleAccountStatus(${data.id}, 0, '${code}')" 
                                        class="action-btn btn btn-sm btn-outline-warning" 
                                        title="Khóa tài khoản">
                                    <i class="fas fa-lock"></i>
                                </button>`;
                            } else {
                                buttons += `
                                <button onclick="customerList.toggleAccountStatus(${data.id}, 1, '${code}')" 
                                        class="action-btn btn btn-sm btn-outline-success" 
                                        title="Mở khóa tài khoản">
                                    <i class="fas fa-unlock"></i>
                                </button>`;
                            }
                        } else {
                            buttons += `
                                <button onclick="customerList.createAccount(${data.id})" 
                                        class="action-btn btn btn-sm btn-outline-primary" 
                                        title="Tạo tài khoản">
                                    <i class="fas fa-user-plus"></i>
                                </button>`;
                        }
                        
                        buttons += `</div>`;
                        return buttons;
                    }
                }
            ],
            language: {
                processing: "Đang tải dữ liệu...",
                search: "Tìm kiếm:",
                lengthMenu: "Hiển thị _MENU_ khách hàng",
                info: "Hiển thị _START_ đến _END_ trong tổng số _TOTAL_ khách hàng",
                infoEmpty: "Hiển thị 0 đến 0 trong tổng số 0 khách hàng",
                infoFiltered: "(lọc từ _MAX_ khách hàng)",
                loadingRecords: "Đang tải...",
                zeroRecords: "Không tìm thấy khách hàng nào",
                emptyTable: "Chưa có dữ liệu",
                paginate: {
                    first: "Đầu",
                    previous: "Trước",
                    next: "Sau",
                    last: "Cuối"
                }
            },
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, 500], [10, 25, 50, 100, 500]],
            order: [[0, 'desc']],
            responsive: true,
            searching: true,
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            initComplete: function() {
                // Bind search events sau khi table đã khởi tạo
                self.bindSearchEvents();
            }
        });
    }

    bindSearchEvents() {
        const self = this;
        let searchTimeout = null;
        
        // Search với delay 500ms cho text inputs
        $('#customerTable thead').on('keyup', 'input[type="text"]', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                console.log('Searching...');
                self.table.draw();
            }, 500);
        });
        
        // Search ngay lập tức cho select
        $('#customerTable thead').on('change', 'select', function() {
            console.log('Filter changed...');
            self.table.draw();
        });
    }

    bindEvents() {
        const self = this;

        // Edit Form Submit
        $('#editForm').on('submit', function(e) {
            e.preventDefault();
            self.updateCustomer();
        });

        // Create Account Form Submit
        $('#createAccountForm').on('submit', function(e) {
            e.preventDefault();
            self.submitCreateAccount();
        });

        // Generate random password
        $('#generatePassword').on('click', function() {
            const password = self.generatePassword();
            $('#account_password').val(password);
            $('#account_password_confirm').val(password);
        });
    }

    // View Customer Detail
    viewCustomer(id) {
        const self = this;
        
        const rowData = this.table.rows().data().toArray().find(row => row.id == id);
        
        if (rowData) {
            self.displayCustomerDetail(rowData);
            new bootstrap.Modal(document.getElementById('viewModal')).show();
        } else {
            $.ajax({
                url: `/admin/customer/view/${id}`,
                method: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        self.displayCustomerDetail(response.data);
                        new bootstrap.Modal(document.getElementById('viewModal')).show();
                    } else {
                        alert('Không thể tải thông tin khách hàng');
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr);
                    alert('Có lỗi xảy ra. Vui lòng thử lại!');
                }
            });
        }
    }

    displayCustomerDetail(customer) {
        $('#view_code').text(customer.code || '-');
        $('#view_name').text(customer.name || '-');
        $('#view_phone').text(customer.phone || '-');
        $('#view_email').text(customer.email || '-');
        $('#view_contact').text(customer.contact || '-');
        $('#view_tax_number').text(customer.tax_number || '-');
        $('#view_warehouse').html(this.getWarehouseBadge(customer.warehouse_id));
        $('#view_status').html(customer.status == '1' 
            ? '<span class="badge bg-success">Hoạt động</span>' 
            : '<span class="badge bg-danger">Ngừng</span>');
        $('#view_address').text(customer.address || '-');
        $('#view_note').text(customer.note || '-');
    }

    editCustomer(id) {
        const self = this;
        const rowData = this.table.rows().data().toArray().find(row => row.id == id);
        
        if (rowData) {
            self.displayEditForm(rowData);
            new bootstrap.Modal(document.getElementById('editModal')).show();
        } else {
            $.ajax({
                url: `/admin/customer/view/${id}`,
                method: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        self.displayEditForm(response.data);
                        new bootstrap.Modal(document.getElementById('editModal')).show();
                    } else {
                        alert('Không thể tải thông tin khách hàng');
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr);
                    alert('Có lỗi xảy ra. Vui lòng thử lại!');
                }
            });
        }
    }

    displayEditForm(customer) {
        $('#edit_id').val(customer.id);
        $('#edit_code').val(customer.code);
        $('#edit_name').val(customer.name);
        $('#edit_phone').val(customer.phone);
        $('#edit_email').val(customer.email);
        $('#edit_contact').val(customer.contact);
        $('#edit_tax_number').val(customer.tax_number);
        $('#edit_warehouse_id').val(customer.warehouse_id);
        $('#edit_status').val(customer.status);
        $('#edit_address').val(customer.address);
        $('#edit_note').val(customer.note);
    }

    updateCustomer() {
        const self = this;
        const id = $('#edit_id').val();
        const data = {
            code: $('#edit_code').val(),
            name: $('#edit_name').val(),
            phone: $('#edit_phone').val(),
            email: $('#edit_email').val(),
            contact: $('#edit_contact').val(),
            tax_number: $('#edit_tax_number').val(),
            warehouse_id: $('#edit_warehouse_id').val(),
            status: $('#edit_status').val(),
            address: $('#edit_address').val(),
            note: $('#edit_note').val(),
            customer_type_id: '7'
        };

        $.ajax({
            url: `/admin/customer/update/${id}`,
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: JSON.stringify(data),
            contentType: 'application/json',
            success: function(response) {
                if (response.status === 'success') {
                    bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
                    alert('Cập nhật khách hàng thành công!');
                    self.table.ajax.reload();
                } else {
                    alert('Có lỗi xảy ra: ' + (response.message || 'Vui lòng thử lại!'));
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                alert('Có lỗi xảy ra. Vui lòng thử lại!');
            }
        });
    }

    deleteCustomer(id, code, name) {
        $('#delete_id').val(id);
        $('#delete_code').text(code);
        $('#delete_name').text(name);
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    confirmDelete() {
        const self = this;
        const id = $('#delete_id').val();

        $.ajax({
            url: `/admin/customer/delete/${id}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status === 'success') {
                    bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
                    alert('Xóa khách hàng thành công!');
                    self.table.ajax.reload();
                } else {
                    alert('Có lỗi xảy ra: ' + (response.message || 'Vui lòng thử lại!'));
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                alert('Có lỗi xảy ra. Vui lòng thử lại!');
            }
        });
    }

    createAccount(id) {
        const self = this;
        const rowData = this.table.rows().data().toArray().find(row => row.id == id);
        
        if (rowData) {
            $('#account_customer_id').val(rowData.id);
            $('#account_customer_code').text(rowData.code);
            $('#account_customer_name').text(rowData.name || 'N/A');
            
            $('#account_username').val(rowData.code);
            $('#account_email').val(rowData.email || '');
            $('#account_phone').val(rowData.phone || '');
            $('#account_full_name').val(rowData.name || '');
            
            new bootstrap.Modal(document.getElementById('createAccountModal')).show();
        } else {
            alert('Không tìm thấy thông tin khách hàng');
        }
    }

    submitCreateAccount() {
        const self = this;
        
        const data = {
            customer_id: $('#account_customer_id').val(),
            username: $('#account_username').val(),
            email: $('#account_email').val(),
            phone: $('#account_phone').val(),
            full_name: $('#account_full_name').val(),
            password: $('#account_password').val(),
            password_confirmation: $('#account_password_confirm').val()
        };

        if (!data.username || !data.password || !data.password_confirmation) {
            alert('Vui lòng điền đầy đủ thông tin bắt buộc!');
            return;
        }

        if (data.password !== data.password_confirmation) {
            alert('Mật khẩu xác nhận không khớp!');
            return;
        }

        $.ajax({
            url: '/admin/customer/create-account',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: JSON.stringify(data),
            contentType: 'application/json',
            success: function(response) {
                if (response.status === 'success') {
                    bootstrap.Modal.getInstance(document.getElementById('createAccountModal')).hide();
                    alert('Tạo tài khoản thành công!');
                    $('#createAccountForm')[0].reset();
                    self.table.ajax.reload();
                } else {
                    alert('Có lỗi xảy ra: ' + (response.message || 'Vui lòng thử lại!'));
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                const errorMsg = xhr.responseJSON?.message || 'Có lỗi xảy ra. Vui lòng thử lại!';
                alert(errorMsg);
            }
        });
    }

    toggleAccountStatus(customerId, newStatus, customerCode) {
        const action = newStatus == 0 ? 'khóa' : 'mở khóa';
        const actionText = newStatus == 0 ? 'KHÓA' : 'MỞ KHÓA';
        
        if (!confirm(`Bạn có chắc chắn muốn ${action} tài khoản của khách hàng ${customerCode}?`)) {
            return;
        }

        const self = this;
        
        $.ajax({
            url: '/admin/customer/toggle-account-status',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: JSON.stringify({
                customer_id: customerId,
                status: newStatus
            }),
            contentType: 'application/json',
            success: function(response) {
                if (response.status === 'success') {
                    alert(`${actionText} tài khoản thành công!`);
                    self.table.ajax.reload();
                } else {
                    alert('Có lỗi xảy ra: ' + (response.message || 'Vui lòng thử lại!'));
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                alert('Có lỗi xảy ra. Vui lòng thử lại!');
            }
        });
    }

    getWarehouseName(id) {
        const warehouses = {
            '1': 'TP.HCM',
            '3': 'Cần Thơ',
            '5': 'Hà Nội'
        };
        return warehouses[id] || 'Khác';
    }

    getWarehouseBadge(id) {
        const colors = {
            '1': 'primary',
            '3': 'info',
            '5': 'success'
        };
        const name = this.getWarehouseName(id);
        const color = colors[id] || 'secondary';
        return `<span class="badge bg-${color}">${name}</span>`;
    }

    reloadTable() {
        this.table.ajax.reload();
    }

    generatePassword(length = 12) {
        const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%";
        let password = "";
        for (let i = 0; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }
        return password;
    }
}

// Initialize when document is ready
let customerList;
$(document).ready(function() {
    customerList = new CustomerList();
});