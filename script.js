function addToCart(productId) {
  fetch("add_to_cart.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + productId
  })
  .then(res => res.text())
  .then(count => {
    document.getElementById("cart-count").innerText = count;
  });
}
