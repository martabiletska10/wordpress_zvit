"use strict";

const productsUrl = 'https://fakestoreapi.com/products';
let cachedProducts = null;
let cart = JSON.parse(localStorage.getItem('cart')) || [];

const productList = document.getElementById('product-list');
const cartIcon = document.getElementById('cart-icon');
const cartCount = document.getElementById('cart-count');
const cartModal = document.getElementById('cart-modal');
const cartItems = document.getElementById('cart-items');
const cartTotal = document.getElementById('cart-total');
const closeButton = document.querySelector('.close-button');

const getProducts = async () => {
  if (cachedProducts) return cachedProducts;
  try {
    const response = await fetch(productsUrl);
    if (!response.ok) throw new Error('Network response was not ok');
    const products = await response.json();
    cachedProducts = products.filter(p => p.category === "electronics").slice(0, 6);
    return cachedProducts;
  } catch (error) {
    console.error("Fetching products failed:", error);
    return [];
  }
};

const renderProducts = async () => {
  const products = await getProducts();
  productList.innerHTML = '';
  products.forEach(product => {
    const productCard = document.createElement('div');
    productCard.classList.add('product-card');
    productCard.setAttribute('data-product-id', product.id);
    productCard.innerHTML = `
      <img src="${product.image}" alt="${product.title}">
      <h3>${product.title}</h3>
      <p class="product-price">Ціна: <span class="price-value">${product.price.toFixed(2)}</span> грн</p>
      <button class="add-to-cart" data-product-id="${product.id}">Додати в кошик</button>
    `;
    productList.appendChild(productCard);
  });
};

const updateCartCount = () => {
  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
  cartCount.textContent = totalItems;
};

const saveCart = () => {
  localStorage.setItem('cart', JSON.stringify(cart));
};

const addToCart = (productId, products) => {
  const product = products.find(p => p.id == productId);
  if (!product) return;
  const cartItem = cart.find(item => item.id == productId);
  if (cartItem) {
    cartItem.quantity += 1;
  } else {
    cart.push({
      id: product.id,
      title: product.title,
      price: product.price,
      image: product.image,
      quantity: 1
    });
  }
  saveCart();
  updateCartCount();
  renderCart();
};

const removeFromCart = (productId) => {
  cart = cart.filter(item => item.id != productId);
  saveCart();
  updateCartCount();
  renderCart();
};

const changeQuantity = (productId, change) => {
  const cartItem = cart.find(item => item.id == productId);
  if (!cartItem) return;
  cartItem.quantity += change;
  if (cartItem.quantity <= 0) {
    removeFromCart(productId);
  } else {
    saveCart();
    updateCartCount();
    renderCart();
  }
};

const renderCart = () => {
  cartItems.innerHTML = '';
  let total = 0;
  cart.forEach(item => {
    const itemTotal = item.price * item.quantity;
    total += itemTotal;
    const cartItem = document.createElement('div');
    cartItem.classList.add('cart-item');
    cartItem.setAttribute('data-product-id', item.id);
    cartItem.innerHTML = `
      <div class="cart-item-details">
        <p class="item-name">${item.title}</p>
        <p>Кількість: <span class="item-quantity">${item.quantity}</span></p>
        <p>Ціна за одиницю: <span class="item-price-per-unit">${item.price.toFixed(2)}</span> грн</p>
        <p>Всього: <span class="item-total-price">${itemTotal.toFixed(2)}</span> грн</p>
        <div class="quantity-controls">
          <button class="decrease-quantity" data-product-id="${item.id}">-</button>
          <button class="increase-quantity" data-product-id="${item.id}">+</button>
        </div>
      </div>
      <div>
        <img src="${item.image}" alt="${item.title}" class="cart-item-image">
        <button class="remove-from-cart" data-product-id="${item.id}">Видалити</button>
      </div>
    `;
    cartItems.appendChild(cartItem);
  });
  cartTotal.innerHTML = <p>Загальна сума: <span class="total-value">${total.toFixed(2)}</span> грн</p>;
};

const toggleModal = () => {
  cartModal.style.display = cartModal.style.display === 'block' ? 'none' : 'block';
};

document.addEventListener('DOMContentLoaded', async () => {
  await renderProducts();
  updateCartCount();
  renderCart();
  productList.addEventListener('click', async (e) => {
    if (e.target.classList.contains('add-to-cart')) {
      const productId = e.target.getAttribute('data-product-id');
      const products = await getProducts();
      addToCart(productId, products);
    }
  });
  cartIcon.addEventListener('click', toggleModal);
  closeButton.addEventListener('click', toggleModal);
  cartItems.addEventListener('click', (e) => {
    const productId = e.target.getAttribute('data-product-id');
    if (e.target.classList.contains('remove-from-cart')) {
      removeFromCart(productId);
    } else if (e.target.classList.contains('decrease-quantity')) {
      changeQuantity(productId, -1);
    } else if (e.target.classList.contains('increase-quantity')) {
      changeQuantity(productId, 1);
    }
  });
  window.addEventListener('click', (e) => {
    if (e.target === cartModal) {
      toggleModal();
    }
  });
});