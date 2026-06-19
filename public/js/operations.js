$(document).ready(function() {
    let currentPage = 1;

    // Set up CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Load operations
    function loadOperations(page = 1) {
        $.ajax({
            url: '/api/operations',
            type: 'GET',
            data: { page: page },
            success: function(response) {
                renderOperations(response.data);
                
                // Extract pagination from Laravel resource meta
                const pagination = {
                    current_page: response.meta.current_page,
                    last_page: response.meta.last_page,
                    per_page: response.meta.per_page,
                    total: response.meta.total,
                    from: response.meta.from,
                    to: response.meta.to
                };
                renderPagination(pagination);
                
                // Update total balance from backend (completed deposits - completed withdrawals)
                $('#total-operations').text(response.totalBalance.toFixed(2) + ' ريال');
                
                currentPage = page;
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                let errorMessage = 'حدث خطأ في تحميل العمليات';
                if (xhr.status === 401) {
                    errorMessage = 'يرجى تسجيل الدخول';
                } else if (xhr.status === 403) {
                    errorMessage = 'غير مصرح لك بالوصول';
                } else if (xhr.status === 500) {
                    errorMessage = 'خطأ في الخادم';
                }
                
                $('#operations-list').html(`
                    <div class="empty-state">
                        <div class="empty-state-icon">⚠️</div>
                        <p style="color: #dc3545;">${errorMessage}</p>
                        <p style="color: #6c757d; font-size: 14px; margin-top: 10px;">Status: ${xhr.status}</p>
                    </div>
                `);
            }
        });
    }

    // Render operations as cards
    function renderOperations(operations) {
        if (operations.length === 0) {
            $('#operations-list').html(`
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <p>لا توجد عمليات</p>
                </div>
            `);
            return;
        }

        let html = '';
        operations.forEach(function(op) {
            const processType = op.processType === 'deposit' ? 'إيداع' : 'سحب';
            const processClass = op.processType === 'deposit' ? 'process-deposit' : 'process-withdrawal';
            const statusText = op.processStatus === 'completed' ? 'مكتملة' : 'معلقة';
            const statusClass = op.processStatus === 'completed' ? 'status-completed' : 'status-pending';
            const date = new Date(op.processCreated).toLocaleDateString('ar-SA', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            html += `
                <div class="operation-card" data-operation-id="${op.id}">
                    <div class="operation-header">
                        <div>
                            <span class="status-badge ${processClass}">${processType}</span>
                        </div>
                        <div class="operation-date">${date}</div>
                    </div>
                    
                    <div class="operation-amount">${op.totalAmount} ريال</div>
                    
                    <div class="operation-detail">
                        <span>المبلغ الأساسي:</span>
                        <span style="font-weight: 600;">${op.processAmount} ريال</span>
                    </div>
                    
                    <div class="operation-detail">
                        <span>المستخدم:</span>
                        <span style="font-weight: 600;">${op.memberName} (${op.memberType})</span>
                    </div>
                    
                    <div class="operation-detail">
                        <span>الحالة:</span>
                        <span class="status-badge ${statusClass}">${statusText}</span>
                    </div>
                    
                    <div class="operation-actions">
                        <button class="btn-details view-details" data-id="${op.id}">
                            التفاصيل
                        </button>
                        ${op.invoiceNumber ? `
                            <button class="btn-invoice view-invoice" data-id="${op.id}" title="عرض الفاتورة">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                            </button>
                        ` : ''}
                    </div>
                </div>
            `;
        });

        $('#operations-list').html(html);
    }

    // Render pagination
    function renderPagination(pagination) {
        if (pagination.last_page <= 1) {
            $('#pagination-container').html('');
            return;
        }

        let html = `
            <button class="pagination-btn" id="prev-page" ${pagination.current_page === 1 ? 'disabled' : ''}>
                السابق
            </button>
            <span class="pagination-info">
                صفحة ${pagination.current_page} من ${pagination.last_page}
            </span>
            <button class="pagination-btn" id="next-page" ${pagination.current_page === pagination.last_page ? 'disabled' : ''}>
                التالي
            </button>
        `;

        $('#pagination-container').html(html);
    }

    // Show operation details
    function showOperationDetails(operationId) {
        $('#operation-modal').show();
        $('#modal-body').html('<div style="text-align: center; padding: 40px;"><div class="loading-spinner"></div></div>');

        $.ajax({
            url: `/api/operations/${operationId}`,
            type: 'GET',
            success: function(response) {
                renderOperationDetails(response.data);
            },
            error: function() {
                $('#modal-body').html('<div style="text-align: center; padding: 40px; color: #dc3545;">حدث خطأ في تحميل التفاصيل</div>');
            }
        });
    }

    // Render operation details in modal
    function renderOperationDetails(operation) {
        const processType = operation.processType === 'deposit' ? 'إيداع' : 'سحب';
        const statusText = operation.processStatus === 'completed' ? 'مكتملة' : 'معلقة';
        
        let html = `
            <div class="detail-row">
                <span class="detail-label">نوع العملية:</span>
                <span class="detail-value">${processType}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">الحالة:</span>
                <span class="detail-value">${statusText}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">المستخدم:</span>
                <span class="detail-value">${operation.member.name}</span>
            </div>
        `;

        if (operation.project) {
            html += `
                <div class="detail-row">
                    <span class="detail-label">رقم المشروع:</span>
                    <span class="detail-value">#${operation.project.id}</span>
                </div>
            `;
        }

        if (operation.transactionRef) {
            html += `
                <div class="detail-row">
                    <span class="detail-label">الرقم المرجعي:</span>
                    <span class="detail-value">${operation.transactionRef}</span>
                </div>
            `;
        }

        html += `
            <div class="detail-row">
                <span class="detail-label">المبلغ الأساسي:</span>
                <span class="detail-value">${operation.amounts.base} ريال</span>
            </div>
        `;

        if (operation.amounts.discount > 0) {
            html += `
                <div class="detail-row">
                    <span class="detail-label">الخصم (${operation.amounts.voucherCode}):</span>
                    <span class="detail-value" style="color: #28a745;">-${operation.amounts.discount} ريال</span>
                </div>
            `;
        }

        html += `
            <div class="detail-row">
                <span class="detail-label">العمولة (${operation.amounts.commissionRate}%):</span>
                <span class="detail-value">${operation.amounts.commission} ريال</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">ضريبة القيمة المضافة (${operation.amounts.taxRate}%):</span>
                <span class="detail-value">${operation.amounts.tax} ريال</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">الإجمالي:</span>
                <span class="detail-value" style="color: #007bff; font-size: 18px;">${operation.amounts.total} ريال</span>
            </div>
        `;

        $('#modal-body').html(html);
    }

    // Show invoice details
    function showInvoiceDetails(operationId) {
        $('#invoice-modal').show();
        $('#invoice-modal-body').html('<div style="text-align: center; padding: 40px;"><div class="loading-spinner"></div></div>');

        $.ajax({
            url: `/api/operations/${operationId}`,
            type: 'GET',
            success: function(response) {
                renderInvoiceDetails(response.data);
            },
            error: function() {
                $('#invoice-modal-body').html('<div style="text-align: center; padding: 40px; color: #dc3545;">حدث خطأ في تحميل الفاتورة</div>');
            }
        });
    }

    // Render invoice details in modal
    function renderInvoiceDetails(operation) {
        if (!operation.invoice) {
            $('#invoice-modal-body').html('<div style="text-align: center; padding: 40px; color: #dc3545;">لا توجد فاتورة لهذه العملية</div>');
            return;
        }

        const invoice = operation.invoice;
        const processType = operation.processType === 'deposit' ? 'إيداع' : 'سحب';
        const statusText = operation.processStatus === 'completed' ? 'مكتملة' : 'معلقة';
        const invoiceDate = new Date(invoice.createdAt).toLocaleString('ar-SA', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        let html = `
            <div class="invoice-header">
                <h3 style="color: #007bff; margin-bottom: 20px;">فاتورة رقم: ${invoice.invoiceNumber}</h3>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">تاريخ الإصدار:</span>
                <span class="detail-value">${invoiceDate}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">نوع العملية:</span>
                <span class="detail-value">${processType}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">حالة العملية:</span>
                <span class="detail-value">${statusText}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">اسم المستخدم:</span>
                <span class="detail-value">${operation.member.name}</span>
            </div>
        `;

        if (operation.project) {
            html += `
                <div class="detail-row">
                    <span class="detail-label">رقم المشروع:</span>
                    <span class="detail-value">#${operation.project.id}</span>
                </div>
            `;
        }

        if (operation.transactionRef) {
            html += `
                <div class="detail-row">
                    <span class="detail-label">الرقم المرجعي للمعاملة:</span>
                    <span class="detail-value">${operation.transactionRef}</span>
                </div>
            `;
        }

        html += `
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #dee2e6;">
            
            <h4 style="color: #343a40; margin-bottom: 15px;">تفاصيل المبالغ:</h4>
            
            <div class="detail-row">
                <span class="detail-label">المبلغ الأساسي:</span>
                <span class="detail-value">${operation.amounts.base} ريال</span>
            </div>
        `;

        if (operation.amounts.discount > 0) {
            html += `
                <div class="detail-row">
                    <span class="detail-label">الخصم (${operation.amounts.voucherCode}):</span>
                    <span class="detail-value" style="color: #28a745;">-${operation.amounts.discount} ريال</span>
                </div>
            `;
        }

        html += `
            <div class="detail-row">
                <span class="detail-label">العمولة (${operation.amounts.commissionRate}%):</span>
                <span class="detail-value">${operation.amounts.commission} ريال</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">ضريبة القيمة المضافة (${operation.amounts.taxRate}%):</span>
                <span class="detail-value">${operation.amounts.tax} ريال</span>
            </div>
            
            <hr style="margin: 20px 0; border: none; border-top: 2px solid #007bff;">
            
            <div class="detail-row" style="font-size: 20px; font-weight: bold;">
                <span class="detail-label" style="color: #007bff;">الإجمالي:</span>
                <span class="detail-value" style="color: #007bff;">${operation.amounts.total} ريال</span>
            </div>
        `;

        $('#invoice-modal-body').html(html);
    }

    // Event handlers
    $(document).on('click', '.view-details', function(e) {
        e.stopPropagation();
        const operationId = $(this).data('id');
        showOperationDetails(operationId);
    });

    $(document).on('click', '.view-invoice', function(e) {
        e.stopPropagation();
        const operationId = $(this).data('id');
        showInvoiceDetails(operationId);
    });

    $(document).on('click', '.operation-card', function(e) {
        if (!$(e.target).hasClass('view-details') && 
            !$(e.target).hasClass('btn-details') &&
            !$(e.target).hasClass('view-invoice') &&
            !$(e.target).hasClass('btn-invoice') &&
            !$(e.target).closest('.view-invoice').length) {
            const operationId = $(this).data('operation-id');
            showOperationDetails(operationId);
        }
    });

    $(document).on('click', '#prev-page', function() {
        if (currentPage > 1) {
            loadOperations(currentPage - 1);
        }
    });

    $(document).on('click', '#next-page', function() {
        loadOperations(currentPage + 1);
    });

    $('.close').click(function() {
        $('#operation-modal').hide();
    });

    $(window).click(function(event) {
        if (event.target.id === 'operation-modal') {
            $('#operation-modal').hide();
        }
    });

    // Close invoice modal
    $('.close-invoice').on('click', function() {
        $('#invoice-modal').hide();
    });

    $(window).on('click', function(event) {
        if ($(event.target).is('#invoice-modal')) {
            $('#invoice-modal').hide();
        }
    });

    // Initial load
    loadOperations();
});
