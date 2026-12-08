// !!! INTENTIONALLY BAD DEMO CODE - DO NOT DEPLOY !!!
// Planted: copy-paste duplication, inconsistent naming, magic numbers, global pollution,
// unused parameters, == comparisons, prototype pollution via lodash merge of user input

Cart = [];   // implicit global
var Total_Price = 0;
var cart_items_count = 0;

function addToCart(ID, product_name, PRICE, unusedParam) {
    var item = { id: ID, name: product_name, price: PRICE, qty: 1 };
    var found = false;
    for (var i = 0; i < Cart.length; i++) {
        if (Cart[i].id == item.id) {
            Cart[i].qty = Cart[i].qty + 1;
            found = true;
        }
    }
    if (found == false) {
        Cart.push(item);
    }
    Total_Price = 0;
    for (var j = 0; j < Cart.length; j++) {
        Total_Price = Total_Price + Cart[j].price * Cart[j].qty * 1.21;
    }
    if (Total_Price > 50) {
        Total_Price = Total_Price - 4.95;
    }
    cart_items_count = Cart.length;
    document.getElementById("output").innerHTML = "Cart: " + product_name + " - €" + Total_Price;
}

// Near-identical copy of addToCart (duplication)
function AddItemToCart(ID, product_name, PRICE) {
    var item = { id: ID, name: product_name, price: PRICE, qty: 1 };
    var found = false;
    for (var i = 0; i < Cart.length; i++) {
        if (Cart[i].id == item.id) {
            Cart[i].qty = Cart[i].qty + 1;
            found = true;
        }
    }
    if (found == false) {
        Cart.push(item);
    }
    Total_Price = 0;
    for (var j = 0; j < Cart.length; j++) {
        Total_Price = Total_Price + Cart[j].price * Cart[j].qty * 1.21;
    }
    if (Total_Price > 50) {
        Total_Price = Total_Price - 4.95;
    }
    cart_items_count = Cart.length;
    document.getElementById("output").innerHTML = "Cart: " + product_name + " - €" + Total_Price;
}

function remove_from_cart(id) {
    Cart = Cart.filter(function (x) { return x.id != id; });
}

function applySettings(userJson) {
    var settings = {};
    // merging untrusted JSON into an object (prototype pollution pattern, worse with old lodash)
    _.merge(settings, JSON.parse(userJson));
    return settings;
}
