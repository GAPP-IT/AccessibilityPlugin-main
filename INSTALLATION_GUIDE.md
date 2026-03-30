# AccessibilityTools Plugin - Installation & Setup Guide

## Quick Start

### Step 1: Install the Plugin

1. Upload the plugin to your plentymarkets system
2. Go to **Plugins » Plugin set overview**
3. Open your plugin set
4. Activate the **AccessibilityTools** plugin
5. Save and deploy the plugin set

### Step 2: Configure the Plugin

1. Navigate to **Plugins » Plugin overview**
2. Click on **AccessibilityTools**
3. Go to **Configuration**
4. Adjust the settings according to your needs:

   - ✅ **Enable Accessibility Toolbar** - Must be checked
   - 📍 **Toolbar Position** - Choose where to display (recommended: bottom-right)
   - 📏 **Maximum Font Size Increase** - Default: 50%
   - 🎨 **Enable High Contrast Mode** - Recommended
   - 📐 **Enable Line Spacing** - Recommended
   - 🔤 **Enable Letter Spacing** - Recommended
   - 💾 **Save User Preferences** - Recommended

5. Click **Save**

### Step 3: Link the Container

**This step connects your accessibility toolbar to a position in your shop's template.**

#### Detailed Steps:

1. **Navigate to CMS**

   - Log into your plentymarkets backend
   - Go to **CMS » Container links** (in the main navigation menu)

2. **Select Your Plugin**

   - In the dropdown menu at the top, select **AccessibilityTools**
   - This shows all available containers from the AccessibilityTools plugin

3. **Find the Accessibility Toolbar Container**

   - Look for: **Accessibility Tools (AccessibilityTools::content.AccessibilityToolbar)**
   - This is the container defined in `plugin.json` dataProviders

4. **Choose a Template Position**

   - Click on the container row to expand linking options
   - You'll see a list of available template containers from Ceres
   - **Recommended positions:**
     - **Ceres::Template.Footer** ⭐ (Best - appears on ALL pages)
     - **Ceres::Template.Header** (Appears at top of all pages)
     - **Ceres::Script.AfterScriptsLoaded** (Alternative for scripts)
   - **Other options:**
     - **Ceres::Homepage.Container1-10** (Only on homepage)
     - See all ~70 Ceres containers in the dropdown

5. **Link the Container**

   - Check the checkbox next to your chosen position (e.g., **Ceres::Template.Footer**)
   - You can link to multiple positions if needed

6. **Save Your Changes**
   - Click **Save** at the bottom of the page
   - The container is now linked!

#### What This Does:

When you link `AccessibilityTools::content.AccessibilityToolbar` to `Ceres::Template.Footer`, the system will:

- Call `AccessibilityToolsContainer->call()` method
- Render `AccessibilityToolbar.twig` template
- Insert the HTML/CSS/JS into the footer of every page

#### Verification:

After saving, you should see:

- The linked position highlighted/checked in the CMS interface
- A confirmation message that settings were saved

#### Visual Guide to Container Linking:

```
plentymarkets Backend Navigation:
┌─────────────────────────────────────────┐
│ CMS » Container links                   │
└─────────────────────────────────────────┘
         ↓
┌─────────────────────────────────────────┐
│ [Dropdown: Select Plugin ▼]             │
│ → Choose "AccessibilityTools"           │
└─────────────────────────────────────────┘
         ↓
┌─────────────────────────────────────────┐
│ Available Containers:                   │
│                                         │
│ ▼ Accessibility Tools                  │
│   AccessibilityTools::content.Acc...   │
│                                         │
│   Link to Ceres containers:            │
│   ☐ Ceres::Template.Header              │
│   ☑ Ceres::Template.Footer   ← CHECK   │
│   ☐ Ceres::Homepage.Container1          │
│   ... (more options)                    │
└─────────────────────────────────────────┘
         ↓
┌─────────────────────────────────────────┐
│          [Save] Button                  │
└─────────────────────────────────────────┘
```

#### Understanding Container Positions:

| Container Position                 | Where It Appears     | Best For                                        |
| ---------------------------------- | -------------------- | ----------------------------------------------- |
| `Ceres::Template.Footer`           | Bottom of every page | ⭐ **Accessibility toolbar** (always available) |
| `Ceres::Template.Header`           | Top of every page    | Navigation aids                                 |
| `Ceres::Script.AfterScriptsLoaded` | After JS loads       | Additional scripts                              |
| `Ceres::Homepage.Container1-10`    | Homepage only        | Homepage-specific content                       |
| `Ceres::SingleItem.*`              | Product pages only   | Product-specific features                       |

💡 **Why Footer is Recommended:**

- Appears on all pages (homepage, product pages, checkout, etc.)
- Non-intrusive position
- Easy access from any page
- Standard accessibility toolbar location

### Step 4: Test the Plugin

1. Open your shop in a browser
2. Look for the accessibility button (♿) in the configured position
3. Click the button to open the accessibility toolbar
4. Test the features:
   - Click **A+** to increase font size
   - Click **A-** to decrease font size
   - Try different **Contrast** modes
   - Adjust **Line Spacing** slider
   - Adjust **Letter Spacing** slider
   - Click **Reset All** to restore defaults

## Recommended Settings

### For Maximum Accessibility

```
✅ Enable Accessibility Toolbar: Yes
📍 Toolbar Position: Bottom Right
📏 Maximum Font Size Increase: 50%
🎨 Enable High Contrast Mode: Yes
📐 Enable Line Spacing: Yes
🔤 Enable Letter Spacing: Yes
💾 Save User Preferences: Yes
```

### For Minimal Impact

```
✅ Enable Accessibility Toolbar: Yes
📍 Toolbar Position: Bottom Right
📏 Maximum Font Size Increase: 30%
🎨 Enable High Contrast Mode: No
📐 Enable Line Spacing: No
🔤 Enable Letter Spacing: No
💾 Save User Preferences: Yes
```

## Troubleshooting

### The toolbar doesn't appear

- ✔️ Check that the plugin is activated in your plugin set
- ✔️ Verify the container is linked correctly
- ✔️ Make sure "Enable Accessibility Toolbar" is checked in configuration
- ✔️ Clear your browser cache and reload the page

### Settings aren't being saved

- ✔️ Check that "Save User Preferences" is enabled
- ✔️ Ensure localStorage is not disabled in the browser
- ✔️ Check browser console for JavaScript errors

### Font size changes don't work

- ✔️ Check for CSS conflicts in your theme
- ✔️ Ensure no `!important` rules override the plugin styles
- ✔️ Test in a different browser to rule out browser-specific issues

### High contrast mode looks wrong

- ✔️ This is normal - high contrast overrides all colors
- ✔️ Users can switch back by clicking "Normal" contrast
- ✔️ You can disable this feature in the configuration if needed

## Customization

### Change Toolbar Colors

Edit `resources/views/content/AccessibilityToolbar.twig` and modify:

```css
.accessibility-toolbar {
  background: #2c3e50; /* Change this */
}

.accessibility-toolbar-toggle {
  background: #3498db; /* Change this */
}
```

### Change Button Icon

Replace the ♿ symbol in the toolbar toggle button:

```html
<button class="accessibility-toolbar-toggle" ...>
  ♿
  <!-- Replace this symbol -->
</button>
```

## WCAG Compliance

This plugin helps you meet WCAG 2.1 Level AA requirements:

- ✅ **1.4.3 Contrast (Minimum)** - High contrast modes
- ✅ **1.4.4 Resize text** - Font size adjustment up to 200%
- ✅ **1.4.8 Visual Presentation** - Line spacing and letter spacing controls
- ✅ **1.4.12 Text Spacing** - User-controlled text spacing

## Best Practices

1. **Positioning**: Place the toolbar where it won't interfere with important content or CTAs
2. **Communication**: Mention accessibility features in your shop's footer or help section
3. **Testing**: Test with actual users who have accessibility needs
4. **Mobile**: Ensure the toolbar is accessible on mobile devices
5. **Updates**: Keep the plugin updated for the latest features and fixes

## Support

For help and questions:

- 📚 Review the README.md file
- 💬 Visit the plentymarkets forum
- 📧 Contact plentymarkets support

---

**Version**: 1.0  
**Last Updated**: October 2025  
**Compatibility**: plentymarkets 7+, Ceres 5+
