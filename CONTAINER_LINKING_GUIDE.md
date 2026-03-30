# Container Linking Guide - AccessibilityTools Plugin

## What is Container Linking?sd

Container linking is how you tell plentymarkets **WHERE** to display your plugin's content in your shop. Think of it as plugging your plugin into specific "slots" in your shop's template.

---

## Step-by-Step: Linking Your Accessibility Toolbar

### 1. Access the CMS Container Links Page

**Path:** `CMS » Container links`

1. Log into your **plentymarkets backend**
2. Look at the left sidebar navigation
3. Click on **CMS** (Content Management System)
4. Click on **Container links**

---

### 2. Select Your Plugin

At the top of the Container links page, you'll see:

```
┌─────────────────────────────────────┐
│ Plugin: [Select plugin ▼]           │
└─────────────────────────────────────┘
```

1. Click on the dropdown
2. Scroll to find **AccessibilityTools**
3. Click to select it

**What happens:** The page now shows all containers that the AccessibilityTools plugin provides.

---

### 3. Locate Your Container

You should now see:

```
Data providers
├─ Accessibility Tools
   └─ AccessibilityTools\Containers\AccessibilityToolsContainer
      Key: AccessibilityTools::content.AccessibilityToolbar
```

This is defined in your `plugin.json` file:

```json
"dataProviders": [
  {
    "key": "AccessibilityTools\\Containers\\AccessibilityToolsContainer",
    "name": "Accessibility Tools",
    "description": "Display accessibility toolbar..."
  }
]
```

---

### 4. Choose Where to Display It

Click on the **Accessibility Tools** row to expand it. You'll see a list of available **Ceres template containers** (positions in your shop where content can be inserted).

#### Available Ceres Containers (Examples):

**Header & Footer:**

- ✅ `Ceres::Template.Footer` ⭐ **RECOMMENDED**
- `Ceres::Template.Header`
- `Ceres::Header.LeftSide`
- `Ceres::Footer.RowOne`
- `Ceres::Footer.RowTwo`

**Scripts & Styles:**

- ✅ `Ceres::Script.AfterScriptsLoaded` (Alternative option)
- `Ceres::Template.Style`

**Homepage:**

- `Ceres::Homepage.Container1` through `Container10`
- `Ceres::Homepage.PaymentMethods`
- `Ceres::Homepage.Shipping`

**Product Pages:**

- `Ceres::SingleItem.BeforePrice`
- `Ceres::SingleItem.AfterAddToBasket`

**Checkout:**

- `Ceres::Checkout`
- `Ceres::Checkout.AfterPlaceOrder`

...and ~60 more containers!

---

### 5. Link the Container

For the **Accessibility Toolbar**, do this:

1. **Find** `Ceres::Template.Footer` in the list
2. **Check** the checkbox next to it ✅
3. Optionally, you can link to multiple positions

```
Available Ceres containers:
☐ Ceres::Template.Header
☑ Ceres::Template.Footer          ← Check this box
☐ Ceres::Script.AfterScriptsLoaded
☐ Ceres::Homepage.Container1
...
```

---

### 6. Save Your Changes

1. Scroll to the bottom of the page
2. Click the **Save** button
3. Wait for confirmation message

✅ **Success!** Your accessibility toolbar is now linked.

---

## How Container Linking Works (Behind the Scenes)

### The Flow:

```
1. User visits any page in shop
         ↓
2. Ceres template renders
         ↓
3. Template reaches Ceres::Template.Footer
         ↓
4. Ceres checks: "What's linked to this container?"
         ↓
5. Finds: AccessibilityTools::content.AccessibilityToolbar
         ↓
6. Calls: AccessibilityToolsContainer->call($twig)
         ↓
7. Renders: AccessibilityToolbar.twig
         ↓
8. Inserts: HTML/CSS/JS into the footer
         ↓
9. Customer sees: ♿ Accessibility button
```

### In Code Terms:

When you link to `Ceres::Template.Footer`, it's like Ceres does this:

```twig
{# In Ceres footer template #}
{% import "Ceres::PageDesign.Macros.LayoutContainer" as LayoutContainer %}

<footer>
    <!-- Footer content -->

    {{ LayoutContainer.show("Ceres::Template.Footer") }}
    {# ↑ This renders your AccessibilityToolbar.twig #}
</footer>
```

---

## Recommended Container Positions for Accessibility Toolbar

### 🥇 Best Choice: `Ceres::Template.Footer`

**Why:**

- ✅ Appears on ALL pages (homepage, products, cart, checkout, etc.)
- ✅ Bottom position = non-intrusive
- ✅ Consistent accessibility access
- ✅ Standard location for accessibility tools
- ✅ Doesn't interfere with header navigation

**When:** Almost always use this!

---

### 🥈 Alternative: `Ceres::Template.Header`

**Why:**

- ✅ Appears on ALL pages
- ✅ More visible immediately
- ⚠️ May interfere with navigation
- ⚠️ Takes up prime real estate

**When:** If you want maximum visibility and don't mind header space.

---

### 🥉 Alternative: `Ceres::Script.AfterScriptsLoaded`

**Why:**

- ✅ Good for script-heavy implementations
- ✅ Loads after core Ceres scripts
- ⚠️ Position is less predictable

**When:** If you add more JavaScript functionality later.

---

### ❌ Not Recommended: Homepage-only containers

**Why:**

- ❌ Only appears on homepage
- ❌ Users can't access from product pages, cart, etc.
- ❌ Poor accessibility practice

**When:** Never for an accessibility toolbar!

---

## Troubleshooting Container Linking

### Problem: "I don't see AccessibilityTools in the plugin dropdown"

**Solutions:**

1. ✔️ Make sure plugin is **activated** in your plugin set
2. ✔️ Deploy the plugin set
3. ✔️ Refresh the container links page
4. ✔️ Check `plugin.json` has correct `dataProviders` section

---

### Problem: "I linked it but toolbar doesn't appear"

**Solutions:**

1. ✔️ Check plugin is **activated** (not just installed)
2. ✔️ Verify **"Enable Accessibility Toolbar"** is checked in plugin configuration
3. ✔️ Clear browser cache and hard refresh (Ctrl+Shift+R)
4. ✔️ Check browser console for JavaScript errors (F12)
5. ✔️ Verify you're viewing a page where the container appears

---

### Problem: "Toolbar appears in wrong position"

**Solutions:**

1. ✔️ Check which container you linked to
2. ✔️ Uncheck unwanted positions
3. ✔️ Link to correct position
4. ✔️ Save and refresh

---

### Problem: "Multiple instances of toolbar appear"

**Solutions:**

1. ✔️ You probably linked to multiple containers
2. ✔️ Uncheck all except `Ceres::Template.Footer`
3. ✔️ Save changes

---

## Multiple Container Linking

You **can** link to multiple containers, but for the accessibility toolbar, **it's not recommended** because:

- ❌ Toolbar would appear multiple times on the same page
- ❌ Confusing for users
- ❌ Wasted resources (duplicate HTML/CSS/JS)

**Exception:** You might link different containers for different purposes:

- Container A: Displays toolbar in footer
- Container B: Adds custom CSS in `Template.Style`
- Container C: Loads additional scripts in `Script.AfterScriptsLoaded`

But for this plugin, **one link to `Template.Footer` is perfect**.

---

## Advanced: Understanding the Container System

### Container Types in plentyShop LTS

According to plentymarkets documentation, there are **~70 containers** available:

#### By Category:

**1. Template & Scripts** (~5 containers)

- `Template.Style` - Add CSS
- `Script.Loader` - Load JS
- `Script.AfterScriptsLoaded` - After core scripts

**2. Static Pages** (~7 containers)

- `StaticPages.PrivacyPolicy`
- `StaticPages.LegalDisclosure`
- `StaticPages.TermsAndConditions`

**3. Homepage** (~15 containers)

- `Homepage.Container1` through `Container10`
- `Homepage.PaymentMethods`
- `Homepage.Shipping`

**4. Header/Footer** (~8 containers)

- `Template.Header`
- `Template.Footer`
- `Header.LeftSide`
- `Footer.RowOne/Two/Three`

**5. Product Pages** (~20 containers)

- `SingleItem.BeforePrice`
- `SingleItem.AfterAddToBasket`
- `SingleItem.AddDetailTabs`

**6. Shopping Cart** (~10 containers)

- `BasketList.BeforeItem`
- `Basket.BeforeCheckoutButton`
- `BasketTotals.AfterItemSum`

**7. Checkout** (~15 containers)

- `Checkout.BeforePlaceOrder`
- `Checkout.AfterShippingAddress`

### Using Multiple Containers (Advanced)

If you wanted to expand this plugin, you could create additional containers:

```json
// In plugin.json
"dataProviders": [
  {
    "key": "AccessibilityTools\\Containers\\AccessibilityToolsContainer",
    "name": "Accessibility Tools",
    "description": "Display accessibility toolbar"
  },
  {
    "key": "AccessibilityTools\\Containers\\StyleContainer",
    "name": "Accessibility Styles",
    "description": "Additional CSS for accessibility"
  },
  {
    "key": "AccessibilityTools\\Containers\\SkipLinksContainer",
    "name": "Skip Navigation Links",
    "description": "Skip to main content links"
  }
]
```

Then link:

- `AccessibilityToolsContainer` → `Ceres::Template.Footer`
- `StyleContainer` → `Ceres::Template.Style`
- `SkipLinksContainer` → `Ceres::Template.Header`

---

## Quick Reference

### For This Plugin:

| Step | Action                                    |
| ---- | ----------------------------------------- |
| 1    | Go to `CMS » Container links`             |
| 2    | Select `AccessibilityTools` from dropdown |
| 3    | Expand `Accessibility Tools` container    |
| 4    | Check ✅ `Ceres::Template.Footer`         |
| 5    | Click `Save`                              |
| 6    | Refresh shop frontend to see toolbar      |

### Container Position Decision Tree:

```
Do you want it on ALL pages?
├─ YES → Use Template.Footer or Template.Header
│   │
│   └─ Should it be top or bottom?
│       ├─ Top → Ceres::Template.Header
│       └─ Bottom → Ceres::Template.Footer ⭐
│
└─ NO → Use specific page containers
    ├─ Homepage only → Homepage.Container1-10
    ├─ Product pages → SingleItem.*
    ├─ Checkout → Checkout.*
    └─ Cart → Basket.*
```

**For accessibility toolbar: Always choose Template.Footer! ⭐**

---

## Additional Resources

- **plentymarkets Docs:** [Template Containers](https://developers.plentymarkets.com/en-gb/developers/main/plentyshop-plugins/template-containers.html)
- **Ceres Plugin:** See all available containers in Ceres source code
- **Your Plugin:** See `plugin.json` for container definitions

---

**Questions?** Check the `INSTALLATION_GUIDE.md` or plentymarkets forum.

**Ready to link?** Follow the 6 steps above and you're done! 🚀
