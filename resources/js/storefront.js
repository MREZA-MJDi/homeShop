// Registers images with Vite so Vite::asset() works in production builds.
import.meta.glob(['../images/**']);

import './storefront/header.js';
import './storefront/catalog.js';
import './storefront/quantity.js';
import './storefront/cart.js';
import './storefront/product-detail.js';
import './storefront/forms.js';
