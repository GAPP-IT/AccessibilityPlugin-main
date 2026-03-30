# AccessibilityTools - Quick Reference Card

## 🎯 For Shop Visitors

### Opening the Accessibility Toolbar

Look for the **♿** button on your screen (usually in the bottom-right corner). Click it to open the accessibility menu.

---

### 📖 Reading Easier

#### Make Text Bigger

1. Click the **A+** button
2. Each click increases text by 10%
3. You can increase up to 150%

#### Make Text Smaller

1. Click the **A-** button
2. Each click decreases text by 10%

#### Add Space Between Lines

1. Move the **Line Spacing** slider to the right
2. More space = easier to read
3. Recommended: 2.0x for comfortable reading

#### Add Space Between Letters

1. Move the **Letter Spacing** slider to the right
2. Helps if letters look crowded
3. Recommended: 1-2px for dyslexia

---

### 👁️ Seeing Better

#### High Contrast (White on Black)

- Click the **High** button
- Great for low vision
- White text on black background

#### Yellow on Black

- Click the **Y/B** button
- Popular for people with light sensitivity
- Yellow text on black background

#### Black on White

- Click the **B/W** button
- Maximum contrast
- Black text on white background

#### Back to Normal Colors

- Click the **Normal** button

---

### 🔄 Reset Everything

Click the red **Reset All** button to return to normal settings.

---

### 💡 Tips

✅ **Your settings are saved!** When you come back, everything will be as you left it.

✅ **Works on mobile too!** All features work on phones and tablets.

✅ **Try different combinations!** Mix font size, contrast, and spacing to find what works best for you.

---

## 🛠️ For Shop Administrators

### Quick Setup Checklist

- [ ] Install and activate the plugin
- [ ] Go to Plugin Configuration
- [ ] Enable "Enable Accessibility Toolbar" ✅
- [ ] Choose toolbar position (recommend: bottom-right)
- [ ] Set maximum font increase (recommend: 50%)
- [ ] Enable all features (High Contrast, Line Spacing, Letter Spacing) ✅
- [ ] Enable "Save User Preferences" ✅
- [ ] Save configuration
- [ ] Go to CMS → Container Links
- [ ] Link "Accessibility Tools" to "Ceres::Template.Footer"
- [ ] Save container links
- [ ] Test on your shop frontend

### Common Issues & Fixes

| Problem               | Solution                                        |
| --------------------- | ----------------------------------------------- |
| Toolbar not visible   | Check plugin is activated & container is linked |
| Settings not saving   | Enable "Save User Preferences" in config        |
| Font size not working | Check for CSS conflicts in your theme           |
| Mobile display issues | Clear cache and test in different browsers      |

### Configuration at a Glance

| Setting           | Recommended  | Why                        |
| ----------------- | ------------ | -------------------------- |
| Enable Toolbar    | ✅ Yes       | Core feature               |
| Position          | Bottom-Right | Conventional location      |
| Max Font Increase | 50%          | Balance usability & layout |
| High Contrast     | ✅ Yes       | Essential for low vision   |
| Line Spacing      | ✅ Yes       | Helps dyslexia             |
| Letter Spacing    | ✅ Yes       | Helps dyslexia             |
| Save Preferences  | ✅ Yes       | Better user experience     |

---

## 🎓 For Developers

### Quick Integration

```twig
{# Already done via container links - no manual code needed! #}
```

### CSS Customization

```css
/* Change toolbar background color */
.accessibility-toolbar {
  background: #yourcolor !important;
}

/* Change button color */
.accessibility-toolbar-toggle {
  background: #yourcolor !important;
}
```

### JavaScript Events

```javascript
// Listen for accessibility changes
document.addEventListener("DOMContentLoaded", function () {
  const observer = new MutationObserver(function (mutations) {
    mutations.forEach(function (mutation) {
      if (mutation.attributeName === "class") {
        // Body classes changed - accessibility setting updated
        console.log("Accessibility setting changed");
      }
    });
  });

  observer.observe(document.body, { attributes: true });
});
```

### Body Classes Applied

```css
.accessibility-font-adjust        /* Font size increased */
/* Font size increased */
.accessibility-high-contrast      /* High contrast mode */
.accessibility-contrast-yellow-black /* Yellow/black mode */
.accessibility-contrast-black-white  /* Black/white mode */
.accessibility-line-spacing       /* Line spacing increased */
.accessibility-letter-spacing; /* Letter spacing increased */
```

---

## 📞 Support Resources

- 📖 **Full Documentation**: See README.md
- 🎯 **Feature Details**: See FEATURES.md
- 📦 **Installation**: See INSTALLATION_GUIDE.md
- 💬 **Forum**: plentymarkets community forum
- 📧 **Support**: plentymarkets support

---

## ✨ Quick Wins

### For maximum accessibility with minimal configuration:

1. Enable all features ✅
2. Set toolbar to bottom-right 📍
3. Allow 50% max font increase 📏
4. Enable preference saving 💾
5. Link to footer container 🔗

### Result:

A fully accessible shop that helps customers with:

- Visual impairments 👁️
- Dyslexia 📖
- Color blindness 🎨
- Light sensitivity ☀️
- Aging-related vision changes 👴👵

---

**Version**: 1.0 | **Updated**: October 2025 | **License**: GNU AGPL
