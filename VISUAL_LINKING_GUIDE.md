# Quick Visual Guide: Linking Your Accessibility Toolbar

## 🎯 Where to Go in plentymarkets Backend

```
plentymarkets Backend
│
├── 📊 Dashboard
├── 📦 Item
├── 🛒 Orders
├── 👥 CRM
├── 📝 CMS  ◄━━━━━━━━ Click here!
│   │
│   ├── Categories
│   ├── Container links  ◄━━━ Then click here!
│   ├── Documents
│   └── Webstore
│
├── ⚙️ Setup
└── 🔌 Plugins
```

---

## 📋 Step-by-Step Visual Process

### Step 1: Navigate
```
┌─────────────────────────────────────────────┐
│  plentymarkets Backend                      │
│  ┌───────────────────────────────┐          │
│  │ Sidebar Navigation            │          │
│  │                               │          │
│  │ > CMS                         │ ◄─ Click │
│  │   > Container links           │ ◄─ Click │
│  │                               │          │
│  └───────────────────────────────┘          │
└─────────────────────────────────────────────┘
```

### Step 2: Select Plugin
```
┌─────────────────────────────────────────────┐
│  CMS » Container links                      │
│  ─────────────────────────────────────────  │
│                                             │
│  Plugin: ┌──────────────────────┐           │
│          │ AccessibilityTools ▼ │ ◄─ Select│
│          └──────────────────────┘           │
│                                             │
└─────────────────────────────────────────────┘
```

### Step 3: Find Your Container
```
┌─────────────────────────────────────────────┐
│  Data providers                             │
│  ─────────────────────────────────────────  │
│                                             │
│  ▼ Accessibility Tools  ◄─ This is yours   │
│    AccessibilityTools\Containers\...        │
│                                             │
│    Description:                             │
│    Display accessibility toolbar for        │
│    font size, contrast, and readability     │
│                                             │
└─────────────────────────────────────────────┘
```

### Step 4: Choose Position & Link
```
┌─────────────────────────────────────────────┐
│  Link data provider to Ceres containers:    │
│  ─────────────────────────────────────────  │
│                                             │
│  ☐ Ceres::Template.Header                   │
│  ☑ Ceres::Template.Footer  ◄─ Check this!  │
│  ☐ Ceres::Script.AfterScriptsLoaded         │
│  ☐ Ceres::Homepage.Container1               │
│  ☐ Ceres::Homepage.Container2               │
│  ☐ Ceres::SingleItem.BeforePrice            │
│  ... (scroll for more)                      │
│                                             │
│  ┌──────┐                                   │
│  │ Save │  ◄─────────────────── Click!      │
│  └──────┘                                   │
└─────────────────────────────────────────────┘
```

### Step 5: Result on Your Shop
```
┌─────────────────────────────────────────────┐
│  Your plentyShop                            │
│  ═══════════════════════════════════════════│
│  [Header with Navigation]                   │
│                                             │
│  [Page Content]                             │
│  [Products, etc.]                           │
│                                             │
│  ─────────────────────────────────────────  │
│  [Footer]                                   │
│                                             │
│                         ┌─────┐             │
│  Footer links...        │  ♿  │ ◄─ Toolbar │
│                         └─────┘    appears  │
└─────────────────────────────────────────────┘
```

---

## 🎨 What Each Container Position Looks Like

### `Ceres::Template.Footer` ⭐ RECOMMENDED
```
┌───────────────────────────────┐
│     Your Shop Page            │
│                               │
│  [Header]                     │
│  [Content]                    │
│  [Products]                   │
│                               │
│  ─────────────────────────    │
│  [Footer]                     │
│  Links | Info | Contact       │
│                    ┌────┐     │
│                    │ ♿  │ ◄── HERE
│                    └────┘     │
└───────────────────────────────┘
```

### `Ceres::Template.Header`
```
┌───────────────────────────────┐
│  [Header/Logo/Nav]            │
│              ┌────┐           │
│              │ ♿  │ ◄──────── HERE
│              └────┘           │
│  ─────────────────────────    │
│                               │
│     Your Shop Page            │
│                               │
│  [Content]                    │
│  [Footer]                     │
└───────────────────────────────┘
```

### `Ceres::Homepage.Container1` ❌ NOT RECOMMENDED
```
┌───────────────────────────────┐
│  HOMEPAGE ONLY                │
│  ─────────────────────────    │
│  [Hero Slider]                │
│           ┌────┐              │
│           │ ♿  │ ◄──────────  Only on
│           └────┘              homepage!
│  [Featured Products]          │
│                               │
│  But NOT on product pages,    │
│  cart, checkout, etc. ✗       │
└───────────────────────────────┘
```

---

## ✅ Checklist: Container Linking

Use this checklist when setting up:

```
Before You Start:
□ Plugin is uploaded to plentymarkets
□ Plugin is activated in plugin set
□ Plugin set is deployed

Linking Process:
□ Navigate to CMS » Container links
□ Select "AccessibilityTools" from dropdown
□ Find "Accessibility Tools" container
□ Check ☑ "Ceres::Template.Footer"
□ Click "Save" button
□ Wait for confirmation message

Verification:
□ Open your shop in browser
□ Look for ♿ button in bottom-right corner
□ Click button to test toolbar opens
□ Test font size controls work
□ Test contrast modes work
□ Check it appears on multiple pages:
  □ Homepage
  □ Product page
  □ Shopping cart
  □ Checkout
```

---

## 🔍 Finding the Container Links Page

### Method 1: Navigation Menu
```
Left Sidebar → CMS → Container links
```

### Method 2: Search
```
Use backend search: Type "Container links"
```

### Method 3: Direct URL (if you know your backend URL)
```
https://YOUR-BACKEND.plentymarkets.com/plenty/cms/container-link
```

---

## 💡 Common Questions

### Q: Can I link to multiple positions?
**A:** Yes, but DON'T for the accessibility toolbar. You'd get duplicate toolbars on the same page.

### Q: What if I don't see my plugin?
**A:** Make sure it's activated in your plugin set and deployed.

### Q: Can I change the position later?
**A:** Yes! Just uncheck the old position, check the new one, and save.

### Q: Do I need to code anything?
**A:** NO! Container linking is done entirely in the backend interface.

### Q: Which position should I choose?
**A:** `Ceres::Template.Footer` - it's the best choice for accessibility toolbars.

---

## 🎓 Remember

```
┌─────────────────────────────────────────┐
│                                         │
│  Container Linking = Telling            │
│  plentymarkets WHERE to show            │
│  your plugin in the shop                │
│                                         │
│  It's just checking a box!              │
│  No coding required! 😊                 │
│                                         │
└─────────────────────────────────────────┘
```

---

## 📚 Need More Help?

- **Detailed Guide:** See `CONTAINER_LINKING_GUIDE.md`
- **Installation Steps:** See `INSTALLATION_GUIDE.md`
- **plentymarkets Docs:** developers.plentymarkets.com

---

**Ready?** Go to CMS » Container links and follow the steps above! 🚀
