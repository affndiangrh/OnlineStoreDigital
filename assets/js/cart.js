// Simulasi menyimpan data ke localStorage
const cartData = {
    "SC F1": { "quantity": 1, "image": "./assets/img/tes.png" },
    "SC V2": { "quantity": 2, "image": "./assets/img/tes.png" },
};

// Menyimpan data ke localStorage
localStorage.setItem('cart', JSON.stringify(cartData));
