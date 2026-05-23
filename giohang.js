// giohang.js
// Bản chỉnh sửa theo hướng an toàn hơn cho project frontend demo:
// - Không render dữ liệu từ localStorage bằng innerHTML để giảm rủi ro DOM XSS.
// - Validate dữ liệu giỏ hàng trước khi hiển thị.
// - Giới hạn số lượng sản phẩm hợp lệ.

function readCart() {
    try {
        const rawCart = JSON.parse(localStorage.getItem('cart')) || [];
        if (!Array.isArray(rawCart)) {
            return [];
        }

        // Lọc dữ liệu không hợp lệ vì localStorage có thể bị người dùng sửa bằng DevTools.
        const validCart = rawCart.filter(isValidCartItem);

        // Ghi lại giỏ hàng đã làm sạch.
        localStorage.setItem('cart', JSON.stringify(validCart));
        return validCart;
    } catch (error) {
        localStorage.removeItem('cart');
        return [];
    }
}

function isValidCartItem(product) {
    return (
        product &&
        typeof product.name === 'string' &&
        product.name.trim().length > 0 &&
        product.name.length <= 100 &&
        Number.isInteger(Number(product.price)) &&
        Number(product.price) > 0 &&
        Number(product.price) <= 100000000 &&
        Number.isInteger(Number(product.quantity)) &&
        Number(product.quantity) > 0 &&
        Number(product.quantity) <= 99
    );
}

function formatMoney(value) {
    return Number(value).toLocaleString('vi-VN') + ' VND';
}

// Hàm cập nhật giỏ hàng khi trang được tải
function loadCartItems() {
    const cart = readCart();
    const cartTable = document.querySelector('.cart-table');
    const cartTableBody = document.querySelector('.cart-table tbody');
    const totalAmountElement = document.getElementById('total-amount');

    if (!cartTable || !cartTableBody || !totalAmountElement) {
        return;
    }

    // Xóa các dòng cũ trong tbody.
    cartTableBody.replaceChildren();

    // Nếu giỏ hàng trống, hiển thị thông báo bằng textContent, không dùng innerHTML.
    if (cart.length === 0) {
        const emptyRow = document.createElement('tr');
        const emptyCell = document.createElement('td');
        emptyCell.colSpan = 5;
        emptyCell.textContent = 'Giỏ hàng của bạn hiện tại trống.';
        emptyRow.appendChild(emptyCell);
        cartTableBody.appendChild(emptyRow);

        totalAmountElement.textContent = 'Tổng tiền: 0 VND';
        return;
    }

    let totalAmount = 0;

    cart.forEach((product, index) => {
        const price = Number(product.price);
        const quantity = Number(product.quantity);
        const productTotal = price * quantity;
        totalAmount += productTotal;

        const row = document.createElement('tr');

        const nameTd = document.createElement('td');
        nameTd.textContent = product.name;

        const quantityTd = document.createElement('td');
        const quantityInput = document.createElement('input');
        quantityInput.type = 'number';
        quantityInput.value = quantity;
        quantityInput.min = '1';
        quantityInput.max = '99';
        quantityInput.className = 'product-quantity';
        quantityInput.dataset.index = String(index);
        quantityTd.appendChild(quantityInput);

        const priceTd = document.createElement('td');
        priceTd.textContent = formatMoney(price);

        const totalTd = document.createElement('td');
        totalTd.className = 'product-total';
        totalTd.textContent = formatMoney(productTotal);

        const actionTd = document.createElement('td');
        const removeBtn = document.createElement('button');
        removeBtn.className = 'remove-item';
        removeBtn.dataset.index = String(index);
        removeBtn.textContent = 'Xóa';
        actionTd.appendChild(removeBtn);

        row.appendChild(nameTd);
        row.appendChild(quantityTd);
        row.appendChild(priceTd);
        row.appendChild(totalTd);
        row.appendChild(actionTd);

        cartTableBody.appendChild(row);
    });

    totalAmountElement.textContent = `Tổng tiền: ${formatMoney(totalAmount)}`;
}

// Cập nhật giỏ hàng khi thay đổi số lượng
function updateCartItem(event) {
    const target = event.target;
    if (!target.classList.contains('product-quantity')) {
        return;
    }

    const index = Number(target.dataset.index);
    const quantity = Number(target.value);
    const cart = readCart();

    if (!Number.isInteger(index) || !cart[index]) {
        alert('Sản phẩm không hợp lệ.');
        loadCartItems();
        return;
    }

    if (!Number.isInteger(quantity) || quantity <= 0 || quantity > 99) {
        alert('Số lượng phải là số nguyên dương từ 1 đến 99.');
        loadCartItems();
        return;
    }

    cart[index].quantity = quantity;
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCartItems();
}

// Xóa sản phẩm khỏi giỏ hàng
function removeCartItem(event) {
    const target = event.target;
    if (!target.classList.contains('remove-item')) {
        return;
    }

    const index = Number(target.dataset.index);
    const cart = readCart();

    if (!Number.isInteger(index) || !cart[index]) {
        alert('Sản phẩm không hợp lệ.');
        loadCartItems();
        return;
    }

    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCartItems();
}

document.addEventListener('DOMContentLoaded', function () {
    loadCartItems();

    const cartTableBody = document.querySelector('.cart-table tbody');
    if (cartTableBody) {
        cartTableBody.addEventListener('input', updateCartItem);
        cartTableBody.addEventListener('click', removeCartItem);
    }
});
