# Logo Assets

## Current Logo
- **File**: `KANIKI-logo.png`
- **Location**: `public/images/KANIKI-logo.png`
- **Usage**: Main application logo with sponsor logos (KANIKI, GForest.co, Adidas, Thailand 2025)
- **Dimensions**: Recommended 1200x300px (4:1 ratio)
- **Format**: PNG with transparent background

## Logo Specifications

### Main Logo (with sponsors)
The logo should include:
1. KANIKI Action Partner logo (left)
2. GForest.co logo
3. Adidas logo (center)
4. Thailand 2025 logo (right)

### File Naming Convention
- Main logo: `KANIKI-logo.png`
- Favicon: `favicon.ico` or `favicon.png`
- Mobile icon: `icon-192.png`, `icon-512.png`

## How to Replace Logo

1. Place your new logo file in this directory: `public/images/KANIKI-logo.png`
2. Ensure the file is optimized for web (compressed, appropriate size)
3. Clear browser cache after replacement
4. The logo will automatically update across all pages

## Logo Usage in Code

The logo is referenced in the following files:
- `resources/views/layouts/navigation.blade.php`
- `resources/views/layouts/guest.blade.php`
- `resources/views/dashboard/superadmin.blade.php`
- `resources/views/dashboard/client.blade.php`
- `resources/views/client/events/show.blade.php`
- And other client pages

All references use: `{{ asset('images/KANIKI-logo.png') }}`

