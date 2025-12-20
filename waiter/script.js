
function filterMenu(category) {
    document.querySelectorAll('.menu-item').forEach(item => {
        item.style.display = item.dataset.category === category ? 'block' : 'none';
    });
}

function updateOrderSummary() {
    const items = {};
    let total = 0;
    
    document.querySelectorAll('.menu-item').forEach(item => {
        const input = item.querySelector('input');
        const quantity = parseInt(input.value);
        if(quantity > 0) {
            const name = item.querySelector('h4').textContent;
            const price = parseFloat(item.querySelector('p').textContent.replace('$', ''));
            total += price * quantity;
            items[name] = (items[name] || 0) + quantity;
        }
    });

    const orderItems = document.querySelector('.order-items');
    orderItems.innerHTML = Object.keys(items).map(name => `
        <div class="order-item">
            <div class="order-item-details">
                <p>${name}</p>
                <span>${items[name]}x</span>
            </div>
        </div>
    `).join('') || '<div class="empty-order">No items selected</div>';

    document.getElementById('order-total').textContent = `$${total.toFixed(2)}`;
    document.getElementById('total-input').value = total.toFixed(2);
}


document.querySelectorAll('.quantity-input').forEach(input => {
    input.addEventListener('change', updateOrderSummary);
});


filterMenu('Burger');