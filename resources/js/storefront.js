import heroImageUrl from '../images/storefront/hero-kitchen.webp';

const heroImage = document.querySelector('[data-hero-image]');
if (heroImage) heroImage.src = heroImageUrl;

import './storefront/header.js';
import './storefront/catalog.js';
import './storefront/quantity.js';
import './storefront/cart.js';
import './storefront/product-detail.js';
import './storefront/forms.js';
import './storefront/reveal.js';
