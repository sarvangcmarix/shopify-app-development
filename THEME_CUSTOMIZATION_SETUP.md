# Making Your App Appear in Shopify Theme Customization

## Quick Setup

Your app is now configured to appear in Shopify's theme customization. Follow these steps to enable it:

### Step 1: Verify Your Setup

The following files have been created:

```
extensions/
├── theme/
│   ├── shopify.extension.toml        # Extension configuration
│   ├── sections/
│   │   └── featured-products.liquid  # Your theme section
│   ├── locales/
│   │   └── en.default.json          # Localization strings
│   └── assets/
```

And the main config:
```
shopify.app.toml                      # App configuration
```

### Step 2: Deploy Your App

**Option A: Using Shopify CLI (Recommended)**

```bash
# Install Shopify CLI if you haven't
npm install -g @shopify/cli

# Deploy your theme app extension
shopify app deploy
```

**Option B: Manual Upload**

1. Go to your Shopify Admin → **Apps and sales channels** → **Your App**
2. Look for **Extensions** section
3. Verify the "Featured Products" extension is listed
4. Ensure it's installed on your store

### Step 3: Add Section to Your Theme

1. Go to **Sales Channels** → **Online Store** → **Themes**
2. Click **Customize** on your active theme
3. In the theme editor, click the **+** button to add a section
4. You should see **"Featured Products"** in the list
5. Click to add it to your page

### Step 4: Configure the Section

In the theme editor, you can now:

- **Section Title** - Change the heading
- **Subtitle** - Add descriptive text
- **Background Color** - Pick a color
- **Padding** - Adjust spacing top/bottom
- **Product IDs** - Enter comma-separated product IDs to display
  - Example: `1234567890,9876543210`
- **Show Rating** - Toggle product ratings on/off

### Step 5: Publish

Click **Save** to apply changes to your live theme.

## Finding Product IDs

To get product IDs:

1. Go to **Products** in your Shopify admin
2. Click on a product
3. Look at the URL: `https://admin.shopify.com/admin/products/1234567890`
4. The number at the end is the product ID

Or use the API:

```bash
curl -X GET "https://your-shop.myshopify.com/admin/api/2024-07/products.json" \
  -H "X-Shopify-Access-Token: your_access_token"
```

## Troubleshooting

### App Extension Not Showing

**Check if extension is enabled:**
```bash
shopify app info
```

**Verify TOML files are valid:**
- `shopify.app.toml` - Must have valid TOML syntax
- `extensions/theme/shopify.extension.toml` - Must be valid TOML

**Clear theme cache:**
- In theme editor: Cmd+Shift+R (Mac) or Ctrl+Shift+R (Windows)
- Or reload the page manually

### Section Not Appearing in Theme Editor

1. **Verify the extension was deployed:**
   ```bash
   shopify app deploy
   ```

2. **Check if section file exists:**
   ```bash
   ls -la extensions/theme/sections/featured-products.liquid
   ```

3. **Verify Liquid syntax:**
   - Use a Liquid validator: https://shopify.dev/tools/theme-code-validators
   - Look for syntax errors in `{% schema %}` block

4. **Check theme compatibility:**
   - Your theme must support theme app extensions
   - Most modern themes (2023+) support this feature

### Products Not Showing in Editor

1. Check that product IDs exist in your store
2. Verify the product IDs are comma-separated: `123,456,789`
3. Ensure product IDs have no spaces: ❌ `123, 456` → ✅ `123,456`

## File Structure Explained

```
shopify.app.toml
├── scopes = "write_products,read_products"    # API permissions
├── app_url = "https://..."                     # Your app URL
└── extension_directories = ["extensions"]      # Where extensions are

extensions/theme/
├── shopify.extension.toml                      # Extension config
│   └── name = "Featured Products..."
├── sections/
│   └── featured-products.liquid                # The actual section
└── locales/
    └── en.default.json                         # Translations
```

## Features of Featured Products Section

✅ **Customizable Settings:**
- Title, subtitle, background color
- Padding top/bottom
- Product selection via IDs
- Show/hide ratings

✅ **Responsive Design:**
- Desktop: 4-column grid
- Tablet: 2-3 columns
- Mobile: 1-2 columns

✅ **Product Display:**
- Product images with lazy loading
- Product title and description (truncated)
- Price and compare-at price
- Product ratings (optional)
- View Product button

✅ **Styling:**
- Hover effects
- Modern card design
- Smooth transitions
- Mobile-optimized

## Advanced: Modifying the Section

To customize the section appearance:

1. Edit `extensions/theme/sections/featured-products.liquid`
2. Modify the `<style>` block for CSS changes
3. Update the `{% schema %}` for new settings
4. Re-deploy: `shopify app deploy`

### Add a New Setting Example

```liquid
{% schema %}
{
  "settings": [
    {
      "type": "text",
      "id": "my_new_setting",
      "label": "My New Setting",
      "default": "Default value"
    }
  ]
}
{% endschema %}
```

Then use it in your Liquid: `{{ section.settings.my_new_setting }}`

## Next Steps

1. ✅ Deploy the app: `shopify app deploy`
2. ✅ Add section to theme in Shopify Admin
3. ✅ Configure with your products
4. ✅ Publish and test
5. 📊 Monitor analytics for engagement

## Support Resources

- **Shopify Theme Development:** https://shopify.dev/themes
- **Liquid Documentation:** https://shopify.dev/api/liquid
- **Theme App Extensions:** https://shopify.dev/apps/theme-extensions
- **Shopify CLI:** https://shopify.dev/docs/api/shopify-cli

## Testing

To test locally before deployment:

```bash
# Serve the app locally
php artisan serve

# In another terminal, expose with ngrok
ngrok http 8000

# Update shopify.app.toml with ngrok URL
# Then deploy
shopify app deploy
```

The section will be available in your store's theme customizer within minutes!
