# Shopify App Section Integration - Quick Start

## What's Been Created

Your Laravel Shopify app now includes a complete theme section integration for "Featured Products" that merchants can use in their theme customizer.

### Files Created:

1. **`public/sections/featured-products.liquid`** 
   - Shopify Liquid theme section template
   - Includes schema for theme editor customization
   - Responsive product grid with images and pricing

2. **`app/Http/Controllers/AppSectionController.php`**
   - Serves section template to theme editor
   - Fetches products from Shopify API
   - Renders section with custom settings

3. **`resources/views/app-section/featured-products.blade.php`**
   - Blade template for server-side rendering
   - Displays products with full styling
   - Mobile responsive layout

4. **Routes Added to `routes/web.php`:**
   - `GET /api/section` - Get section Liquid template
   - `GET /api/section/products` - Fetch available products
   - `POST /api/section/render` - Render section with settings

5. **Database Migration**
   - `database/migrations/2024_12_11_create_shops_table.php`
   - Creates `shops` table for storing shop credentials

6. **Documentation**
   - `SHOPIFY_APP_SECTION_GUIDE.md` - Complete integration guide

## How It Works

1. **Theme Editor**: Merchant adds the "Featured Products" section to their theme
2. **Settings**: They configure:
   - Title & Subtitle
   - Background color
   - Featured product IDs (comma-separated)
3. **App Backend**: The Laravel app fetches real-time product data from Shopify API
4. **Rendering**: Section displays with merchant's store data and styling

## API Reference

### Get Section Liquid
```bash
curl https://your-app.ngrok.io/api/section
```

### Get Available Products
```bash
curl https://your-app.ngrok.io/api/section/products
```
Returns product list with ID, title, image, price for theme editor.

### Render Section with Settings
```bash
curl -X POST https://your-app.ngrok.io/api/section/render \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Best Sellers",
    "subtitle": "Top products",
    "background_color": "#f5f5f5",
    "product_ids": "123456789,987654321"
  }'
```

## Setup Checklist

- [ ] Run migration: `php artisan migrate`
- [ ] Ensure `shops` table exists with `shop_domain` and `access_token`
- [ ] OAuth callback saves shop credentials to database
- [ ] App has `read_products` scope in `.env`
- [ ] Test `/api/section/products` endpoint
- [ ] Add section to your theme in Shopify admin
- [ ] Configure section in theme editor
- [ ] Publish theme

## Database Table Schema

```sql
CREATE TABLE shops (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  shop_domain VARCHAR(255) UNIQUE NOT NULL,
  access_token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Example Theme Usage

Once integrated, merchants can add to their theme like:

```liquid
{% section "featured-products" %}
```

Or customize in theme editor:
- Title: "Best Sellers"
- Subtitle: "Customer favorites"
- Background: #ffffff
- Products: 1234567890,9876543210,5555555555

## Security Notes

- ✅ Access token stored in `shops` table (ensure encrypted in production)
- ✅ OAuth flow validates shop parameter
- ✅ API endpoints check for shop existence
- ✅ Use HTTPS in production (https://ngrok.io for development)

## Next Steps

1. **Test the endpoints**:
   ```bash
   curl http://localhost:8000/api/section/products
   ```

2. **Add to your Shopify theme** via Admin > Themes > Code Editor

3. **Extend with more sections**:
   - Testimonials section
   - Newsletter signup
   - Banner/hero section
   - Product carousel

4. **Add product picker UI** to the app dashboard for easier management

## Troubleshooting

**Products endpoint returns 401 error**
- Ensure OAuth was completed successfully
- Check `shops` table has correct `shop_domain` and `access_token`
- Verify access token has `read_products` scope

**Section not appearing in theme editor**
- Clear theme editor cache (CTRL+F5)
- Verify the Liquid section file is properly formatted
- Check browser console for errors

**Styling not showing**
- CSS is embedded in Liquid section
- Theme styles may override; use `!important` for critical styles
- Check Shopify theme CSS conflicts

Need help? See `SHOPIFY_APP_SECTION_GUIDE.md` for detailed documentation.
