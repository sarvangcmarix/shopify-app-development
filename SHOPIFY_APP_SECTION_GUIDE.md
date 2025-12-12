# Shopify App Section Integration Guide

This Laravel app provides a custom Shopify theme section called "Featured Products" that can be added to your Shopify store's theme via the theme editor.

## Overview

The app includes:
- **Featured Products Liquid Section** (`public/sections/featured-products.liquid`) - A reusable theme section for displaying featured products
- **App Section Controller** (`app/Http/Controllers/AppSectionController.php`) - Backend endpoints for theme integration
- **Theme Customization** - Settings for title, subtitle, background color, and product selection

## Installation & Integration

### Step 1: Upload the Section to Your Theme

1. In your Shopify admin, go to **Sales Channels** > **Online Store** > **Themes**
2. Find your active theme and click **Customize** (or create a new theme)
3. In the theme editor, click the **+** button to add a section
4. Select **"Featured Products"** section (if available) or upload the custom section

### Step 2: Manual Section Upload (If Not Auto-Detected)

If the section isn't automatically available:

1. Download the section file from: `public/sections/featured-products.liquid`
2. In your theme editor, use the code editor to add the section:
   - Go to **Code** (left sidebar)
   - Expand **Sections** folder
   - Click **Add a new section**
   - Name it `featured-products.liquid`
   - Paste the content from `public/sections/featured-products.liquid`
   - Save

### Step 3: Configure the Section

Once added to your theme:

1. **Section Title** - Set a custom title (default: "Featured Products")
2. **Subtitle** - Add a description
3. **Background Color** - Choose a background color for the section
4. **Product IDs** - Enter comma-separated Shopify product IDs to feature
   - Example: `123456789,987654321,456789123`

### Step 4: Publish Your Changes

Click **Save** to apply the section to your live theme.

## API Endpoints

The app provides several endpoints for theme and app integration:

### Get Section Template
```
GET /api/section
```
Returns the Liquid template for the featured products section.

### Fetch Products for Section
```
GET /api/section/products
```
Returns a list of available products that can be featured. Response:
```json
{
  "success": true,
  "products": [
    {
      "id": 123456789,
      "title": "Product Name",
      "handle": "product-name",
      "image": "https://...",
      "price": "99.99"
    }
  ],
  "count": 50
}
```

### Render Section with Settings
```
POST /api/section/render
```
Server-side renders the section with specific settings.

**Body Parameters:**
```json
{
  "title": "Featured Products",
  "subtitle": "Our best sellers",
  "background_color": "#f5f5f5",
  "product_ids": "123456789,987654321"
}
```

## File Structure

```
shopify-app-1/
├── public/
│   └── sections/
│       └── featured-products.liquid      # Liquid template
├── app/Http/Controllers/
│   └── AppSectionController.php          # Section controller
├── resources/views/
│   └── app-section/
│       └── featured-products.blade.php   # Blade render view
└── routes/
    └── web.php                           # Routes
```

## Features

- ✅ Customizable title and subtitle
- ✅ Background color picker
- ✅ Product selector (via product IDs)
- ✅ Responsive grid layout
- ✅ Hover animations
- ✅ Product images and pricing
- ✅ Product links

## Styling

The section includes built-in CSS with:
- Responsive grid (auto-fill, minmax 250px)
- Product cards with shadows
- Hover animations
- Mobile-friendly design

You can customize the styles by editing the `<style>` block in `featured-products.liquid`.

## Database Requirements

Ensure your app has a `shops` table with:
- `shop_domain` (string) - The shop's domain (e.g., "store.myshopify.com")
- `access_token` (string) - Shopify API access token

Migration example:
```php
Schema::create('shops', function (Blueprint $table) {
    $table->id();
    $table->string('shop_domain')->unique();
    $table->string('access_token');
    $table->timestamps();
});
```

## Troubleshooting

### Section not appearing in theme editor
- Ensure the app is properly installed on the store
- Check that the access token has `read_products` scope
- Verify `shops` table has correct shop data

### Products not loading
- Check API access token permissions
- Verify product IDs are correct
- Check network logs in browser console

### Styling issues
- Clear browser cache (Cmd+Shift+R or Ctrl+Shift+R)
- Verify Liquid syntax is correct
- Check for CSS conflicts with theme

## Next Steps

1. **Add product picker UI** - Create a modal/dialog in the app for easier product selection
2. **Add more sections** - Create sections for testimonials, banners, etc.
3. **Persist settings** - Store section configurations in database
4. **Advanced filtering** - Filter products by category, tags, etc.
5. **A/B Testing** - Add analytics to track section performance

## Support

For issues or questions, check:
- [Shopify Theme Development](https://shopify.dev/themes)
- [Shopify App Requirements](https://shopify.dev/apps)
- Laravel documentation: https://laravel.com/docs
