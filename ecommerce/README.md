# StyleHub - E-Commerce Clothing Store

A modern, fully-functional e-commerce website for a clothing store built with HTML, CSS (Tailwind), and JavaScript.

## Features

### Customer Features
- **Product Browsing**
  - Browse products by category (Men's, Women's, Kids', Accessories)
  - Search functionality
  - Product filtering by price, size, and category
  - Sort products by price, name, or featured status

- **Product Details**
  - Detailed product pages with images
  - Size and color selection
  - Product ratings and reviews
  - Related products suggestions

- **Shopping Cart**
  - Add/remove items from cart
  - Adjust quantities
  - Persistent cart using localStorage
  - Real-time cart total calculation
  - Slide-out cart sidebar

- **Checkout Process**
  - Multi-step checkout flow
  - Shipping information form
  - Payment information (demonstration only)
  - Order summary
  - Order confirmation page

- **User Account**
  - Login/Signup functionality
  - Account dashboard
  - Order history view
  - Wishlist feature

- **Additional Pages**
  - About Us page
  - Contact page with form
  - FAQ section

### Technical Features
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **Modern UI**: Clean, professional design using Tailwind CSS
- **Local Storage**: Cart persistence and user session management
- **No Backend Required**: Fully functional frontend that can be deployed anywhere
- **SEO Friendly**: Semantic HTML and proper meta tags

## Project Structure

```
ecommerce/
├── index.html              # Homepage
├── shop.html               # Products listing page
├── product-detail.html     # Individual product page
├── checkout.html           # Checkout page
├── order-confirmation.html # Order confirmation page
├── account.html            # User account/login page
├── about.html              # About us page
├── contact.html            # Contact page
├── css/
│   └── style.css          # Custom CSS styles
└── js/
    ├── products.js        # Product data and utilities
    ├── cart.js            # Shopping cart functionality
    ├── main.js            # Homepage scripts
    ├── shop.js            # Shop page scripts
    ├── product-detail.js  # Product detail page scripts
    ├── checkout.js        # Checkout page scripts
    └── account.js         # Account page scripts
```

## Getting Started

### Installation

1. No installation required! This is a static website that runs in any modern web browser.

2. Simply open `index.html` in your browser or serve it using a local web server:

```bash
# Using Python 3
python -m http.server 8000

# Using Node.js http-server
npx http-server

# Using PHP
php -S localhost:8000
```

3. Navigate to `http://localhost:8000` in your browser.

### Usage

1. **Browse Products**: Click on "Shop" in the navigation or select a category
2. **View Product Details**: Click on any product card
3. **Add to Cart**: Click "Add to Cart" button on product pages
4. **Checkout**: Click the cart icon and proceed to checkout
5. **Complete Order**: Fill in shipping and payment details (demo only)

## Product Catalog

The website includes 16 sample products across 4 categories:

- **Men's Clothing**: Jackets, T-shirts, Chinos, Shirts
- **Women's Clothing**: Dresses, Jeans, Blazers, Sweaters
- **Kids' Clothing**: T-shirts, Overalls, Hoodies, Leggings
- **Accessories**: Bags, Sunglasses, Beanies, Belts

## Customization

### Adding Products

Edit `js/products.js` to add new products:

```javascript
{
    id: 17,
    name: "Product Name",
    category: "men", // men, women, kids, accessories
    price: 49.99,
    originalPrice: 69.99, // Optional, for sale items
    image: "https://example.com/image.jpg",
    description: "Short description",
    fullDescription: "Detailed description",
    rating: 4.5,
    reviews: 100,
    colors: ["Black", "White"],
    sizes: ["S", "M", "L"],
    featured: true, // Display on homepage
    sale: false
}
```

### Styling

- Edit `css/style.css` for custom styles
- Tailwind CSS classes are used throughout for rapid styling
- Color scheme can be changed by modifying the indigo/purple color classes

### Branding

Replace "StyleHub" with your brand name in:
- All HTML files (navigation and footer)
- `README.md`
- Page titles and meta tags

## Technologies Used

- **HTML5**: Semantic markup
- **Tailwind CSS 2.2.19**: Utility-first CSS framework
- **Font Awesome 6.0**: Icons
- **Vanilla JavaScript**: No frameworks, pure JS
- **LocalStorage API**: Data persistence

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Features Roadmap

Future enhancements that could be added:

- [ ] Backend integration (Node.js, PHP, or Python)
- [ ] Database for products and orders
- [ ] Real payment gateway integration (Stripe, PayPal)
- [ ] User authentication with backend
- [ ] Admin panel for managing products
- [ ] Email notifications
- [ ] Product reviews system
- [ ] Wishlist functionality
- [ ] Size guide modal
- [ ] Product zoom/gallery
- [ ] Gift cards
- [ ] Discount codes
- [ ] Social sharing
- [ ] Live chat support

## Deployment

### Static Hosting Options

This website can be deployed to any static hosting service:

1. **Vercel**
   ```bash
   vercel deploy
   ```

2. **Netlify**
   - Drag and drop the `ecommerce` folder to Netlify

3. **GitHub Pages**
   - Push to GitHub repository
   - Enable GitHub Pages in repository settings

4. **AWS S3 + CloudFront**
   - Upload files to S3 bucket
   - Configure static website hosting

5. **Firebase Hosting**
   ```bash
   firebase deploy
   ```

## License

This project is open source and available for personal and commercial use.

## Support

For questions or issues, please visit the Contact page or open an issue in the repository.

## Credits

- Design inspiration from modern e-commerce websites
- Product images from Unsplash (placeholder URLs)
- Icons from Font Awesome
- CSS framework: Tailwind CSS

---

**Built with ❤️ for your clothing store business**
