document.addEventListener("DOMContentLoaded", () => {
  const cartButtons = document.querySelectorAll(".add-to-cart");

  cartButtons.forEach(button => {
    button.addEventListener("click", () => {
      const foodId = button.dataset.id;
      fetch(`add_to_cart.php?id=${foodId}`)
        .then(res => res.text())
        .then(data => {
          alert("Item added to cart!");
        })
        .catch(err => {
          console.error("Error adding to cart", err);
        });
    });
  });
});
