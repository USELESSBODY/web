function loadProducts(query = "") {
    fetch(`../backend/get_products.php?search=${query}`)
    .then(res => res.json())
    .then(data => {
        let html = "";

        data.forEach(p => {
            html += `
                <div class="product">
                    <h3>${p.name}</h3>
                    <p>${p.description}</p>
                    <b>${p.price} RON</b><br><br>

                    <button onclick="buy('${p.name}', ${p.price})">
                        Buy
                    </button>
                </div>
            `;
        });

        document.getElementById("products").innerHTML = html;
    });
}

// initial load
loadProducts();

// search event
document.getElementById("search").addEventListener("input", function () {
    loadProducts(this.value);
});

function buy(name, price) {
    localStorage.setItem("productName", name);
    localStorage.setItem("productPrice", price);
    window.location.href = "checkout.html";
}