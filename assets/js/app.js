// assets/js/app.js

document.addEventListener('DOMContentLoaded', () => {
    // Dynamic Customer Search in Order Creation
    const customerPhoneInput = document.getElementById('customer_phone_search');
    if (customerPhoneInput) {
        customerPhoneInput.addEventListener('input', debounce(async (e) => {
            const term = e.target.value;
            if (term.length > 2) {
                try {
                    const response = await fetch(`${BASE_URL}/api/customers/search?term=${term}`);
                    const data = await response.json();
                    
                    const resultDiv = document.getElementById('customer_search_results');
                    resultDiv.innerHTML = '';
                    
                    if (data.length > 0) {
                        data.forEach(customer => {
                            const div = document.createElement('div');
                            div.className = 'search-result-item';
                            div.innerHTML = `<strong>${customer.first_name} ${customer.last_name}</strong> - ${customer.phone}<br><small>${customer.address}</small>`;
                            div.onclick = () => selectCustomer(customer);
                            resultDiv.appendChild(div);
                        });
                        resultDiv.style.display = 'block';
                    } else {
                        resultDiv.innerHTML = '<div class="search-result-item">Müşteri bulunamadı. Yeni müşteri ekleyin.</div>';
                        resultDiv.style.display = 'block';
                        document.getElementById('new_customer_fields').style.display = 'block';
                        document.getElementById('new_customer_phone').value = term;
                    }
                } catch (error) {
                    console.error('Arama hatası:', error);
                }
            } else {
                document.getElementById('customer_search_results').style.display = 'none';
            }
        }, 300));
    }

    // Order Type Toggle
    const orderTypeSelect = document.getElementById('order_type');
    if (orderTypeSelect) {
        orderTypeSelect.addEventListener('change', (e) => {
            const val = e.target.value;
            const deliveryFields = document.getElementById('delivery_fields');
            if (val === 'delivery') {
                deliveryFields.style.display = 'block';
            } else {
                deliveryFields.style.display = 'none';
            }
        });
    }

    // Order Items Calculation
    const productRows = document.querySelectorAll('.product-row');
    productRows.forEach(row => {
        const qtyInput = row.querySelector('.product-qty');
        if (qtyInput) {
            qtyInput.addEventListener('input', calculateTotal);
            qtyInput.addEventListener('change', calculateTotal);
        }
    });

    const productsContainer = document.getElementById('products_container');
    if (productsContainer) {
        productsContainer.addEventListener('input', calculateTotal);
        productsContainer.addEventListener('change', calculateTotal);
    }

    const paymentStatusSelect = document.getElementById('payment_status');
    if (paymentStatusSelect) {
        paymentStatusSelect.addEventListener('change', calculateTotal);
    }

    calculateTotal();
});

window.calculateTotal = calculateTotal;
window.selectCustomer = selectCustomer;

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function selectCustomer(customer) {
    document.getElementById('customer_id').value = customer.id;
    document.getElementById('customer_phone_search').value = customer.phone + ' (' + customer.first_name + ' ' + customer.last_name + ')';
    document.getElementById('customer_search_results').style.display = 'none';
    document.getElementById('new_customer_fields').style.display = 'none';
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.product-row').forEach(row => {
        const qtyInput = row.querySelector('.product-qty');
        const priceInput = row.querySelector('.product-price-input');
        if (!qtyInput || !priceInput) return;

        const qty = parseFloat(qtyInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        if (qty > 0) {
            total += qty * price;
        }
    });

    const roundedTotal = total.toFixed(2);
    const totalInput = document.getElementById('total_amount');
    const totalDisplay = document.getElementById('total_display');
    const paymentStatus = document.getElementById('payment_status');
    const paidDisplay = document.getElementById('paid_display');
    const paymentAmountInput = document.getElementById('payment_amount');

    if (totalInput) totalInput.value = roundedTotal;
    if (totalDisplay) totalDisplay.innerText = roundedTotal + ' ₺';

    if (paidDisplay && paymentAmountInput && paymentStatus) {
        const isPaid = paymentStatus.value === 'paid';
        const paidAmount = isPaid ? roundedTotal : '0.00';
        paidDisplay.innerText = paidAmount + ' ₺';
        paymentAmountInput.value = paidAmount;
    }
}

function updateOrderStatus(orderId, status) {
    if(confirm('Sipariş durumunu güncellemek istediğinize emin misiniz?')) {
        const formData = new FormData();
        formData.append('order_id', orderId);
        formData.append('status', status);

        fetch(`${BASE_URL}/api/orders/update_status`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload();
            } else {
                alert('Güncelleme başarısız!');
            }
        });
    }
}
