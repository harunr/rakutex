# RakuTex BD — Official Landing Page & cPanel Deployment Guide

This package contains the complete, modern, high-converting single-page landing page for **RakuTex BD** (`rakutex.com`), built to serve as the live corporate presence before the main WordPress site is launched.

---

## 📁 Project Structure

```text
rakutexbd/
├── index.html                   # High-performance, modern single-page website
├── send-inquiry.php             # Secure backend inquiry handler (emails + backup JSON log)
├── .htaccess                    # LiteSpeed / Apache compression, security headers & caching
├── assets/
│   ├── css/
│   │   └── style.css            # Custom CSS with RakuTex brand palette & responsive styles
│   ├── js/
│   │   └── main.js              # Mobile menu, modals, FAQ accordion & AJAX form submit
│   ├── images/
│   │   ├── logo.svg             # Exact RakuTex BD logo mark & typography (vector)
│   │   ├── logo-white.svg       # Inverted logo for dark backgrounds
│   │   ├── favicon.svg          # Golden 'R' clothes hanger favicon
│   │   ├── business-card.jpg    # Verified visiting card of CEO Kazi Zakaria
│   │   ├── hero-denim-apparel.jpg
│   │   ├── about-factory.jpg
│   │   ├── product-denim.jpg
│   │   ├── product-knitwear.jpg
│   │   ├── quality-control.jpg
│   │   ├── private-label.jpg
│   │   └── shipping-export.jpg
│   └── data/
│       └── inquiries.json       # Protected log of client sourcing inquiries
└── rakutex-landing-page.zip     # One-click deployment bundle for cPanel File Manager
```

---

## 🚀 How to Deploy to cPanel in Under 2 Minutes

Based on your cPanel login (`https://rakutex.com:2083`), follow these simple steps to replace the current `Index of /` screen with your live landing page:

### Step 1: Open cPanel File Manager
1. Log in to your cPanel dashboard at `https://rakutex.com:2083`.
2. Under the **Files** section, click on **File Manager**.
3. In the left directory tree, navigate to **`public_html`**.

### Step 2: Upload the Zip Bundle
1. Click the **Upload** button in the top toolbar of File Manager.
2. Select or drag-and-drop `rakutex-landing-page.zip` from your computer (`c:\xampp\htdocs\works\rakutexbd\rakutex-landing-page.zip`).
3. Once the upload progress bar turns green (100%), click **"Go Back to /home/rakuadmn/public_html"**.

### Step 3: Extract the Files
1. Right-click on `rakutex-landing-page.zip` inside `public_html`.
2. Click **Extract** -> **Extract File(s)** to `/public_html`.
3. Ensure the extracted files (`index.html`, `send-inquiry.php`, `.htaccess`, and `assets/`) reside directly in `public_html/`.
4. (Optional) Delete `rakutex-landing-page.zip` from the server to keep your directory clean.

### Step 4: Verify Live Website
1. Visit **`https://rakutex.com`** in your browser.
2. Hard-refresh using `Ctrl + F5` (Windows) or `Cmd + Shift + R` (Mac).
3. Your brand-new, modern landing page will be instantly live with active SSL!

---

## 🧪 Testing Locally (Offline / XAMPP)

Because this project is located in `c:\xampp\htdocs\works\rakutexbd`:
- **Direct Browser Preview:** Simply double-click `index.html` to open it in Chrome, Edge, or Firefox.
- **Via PHP Built-in Server:**
  Open PowerShell in this directory and run:
  ```powershell
  php -S localhost:8080
  ```
  Then visit `http://localhost:8080` in your browser.

---

## 📧 How Sourcing Inquiries Work

1. When a client submits the quote request form or the modal dialog:
   - An email is sent via PHP `mail()` directly to **`zakaria@rakutex.com`**.
   - The buyer receives an instant positive confirmation message on screen.
   - The inquiry details are simultaneously backed up into `assets/data/inquiries.json` on your server (protected from public web access by `.htaccess`).
2. Quick WhatsApp buttons are integrated (`+880 1676 792044`), allowing prospective international buyers to initiate immediate conversations directly with CEO Kazi Zakaria.

---

## 🔄 Future Roadmap: Transitioning to Main WordPress Site

When you and the client are ready to build the full multi-page WordPress website:
1. In cPanel, navigate to **WordPress Manager by Softaculous** (visible in your cPanel sidebar).
2. Install WordPress either:
   - On a staging subdomain (e.g. `staging.rakutex.com` or `dev.rakutex.com`) so the current landing page remains live to prospective clients.
   - Or in a subfolder like `rakutex.com/wp/` during development.
3. Once the WordPress site design is finalized, simply migrate it to the root `public_html` directory to launch seamlessly!
