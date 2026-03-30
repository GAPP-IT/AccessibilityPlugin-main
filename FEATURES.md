# AccessibilityTools Plugin - Features Documentation

## Overview

The AccessibilityTools plugin provides a comprehensive suite of accessibility features designed to make your plentymarkets shop more inclusive and user-friendly for people with visual impairments and reading difficulties.

---

## Features Breakdown

### 1. 📱 Floating Accessibility Toolbar

A persistent, minimizable toolbar that gives users quick access to all accessibility features.

**Features:**

- Click the ♿ icon to open/close the toolbar
- Configurable position (4 options)
- Non-intrusive, fixed positioning
- Mobile responsive
- Always accessible

**Admin Configuration:**

- Enable/disable the entire toolbar
- Choose position: bottom-right, bottom-left, top-right, top-left

---

### 2. 🔤 Font Size Adjustment

Allow users to increase or decrease the size of all text on your shop.

**User Controls:**

- **A-** button: Decrease font size by 10%
- **A+** button: Increase font size by 10%
- Real-time visual feedback showing current percentage
- Can decrease down to 80% or increase up to configured maximum

**Admin Configuration:**

- Set maximum font size increase (default: 50%)
- Cannot be disabled (core accessibility feature)

**How it works:**

- Applies percentage-based scaling to the entire page
- Maintains relative proportions
- Works with responsive design
- Does not break layout

**Example:**

```
Normal: 100%
Click A+: 110%
Click A+ again: 120%
Click A-: 110%
Reset: 100%
```

---

### 3. 🎨 High Contrast Modes

Multiple contrast schemes to help users with low vision or color blindness.

**Available Modes:**

#### Normal Mode

- Default shop appearance
- No modifications

#### High Contrast (White on Black)

- Black background
- White text
- Yellow links
- Maximum contrast for readability

#### Yellow on Black

- Black background
- Yellow text
- Popular choice for low vision users
- Reduces eye strain

#### Black on White

- White background
- Black text
- Blue links
- Clean, high-contrast appearance

**Admin Configuration:**

- Enable/disable all contrast modes
- When disabled, only Normal mode is available

**How it works:**

- CSS classes applied to body element
- Overrides all colors with `!important` rules
- Maintains visual hierarchy
- Images reduced opacity for better text visibility

---

### 4. 📐 Line Spacing Adjustment

Control the space between lines of text for improved readability.

**User Controls:**

- Slider control from 1.0x to 3.0x
- Real-time preview
- Step increment: 0.1
- Default: 1.5x (standard recommended spacing)

**Admin Configuration:**

- Enable/disable line spacing control

**Benefits:**

- Helps users with dyslexia
- Reduces line-skipping when reading
- Improves focus on individual lines
- WCAG 2.1 compliance (Success Criterion 1.4.8)

**Recommended ranges:**

- **1.0x - 1.4x**: Tight, normal reading
- **1.5x - 2.0x**: Comfortable, recommended
- **2.0x - 3.0x**: Extra space for significant reading difficulties

---

### 5. 🔠 Letter Spacing Adjustment

Control the space between individual characters.

**User Controls:**

- Slider control from 0px to 5px
- Real-time preview
- Step increment: 0.5px
- Default: 0px (normal spacing)

**Admin Configuration:**

- Enable/disable letter spacing control

**Benefits:**

- Helps users with dyslexia
- Reduces letter crowding
- Improves character recognition
- WCAG 2.1 compliance (Success Criterion 1.4.12)

**Recommended ranges:**

- **0px**: Normal
- **1px - 2px**: Slight increase, helps most users
- **3px - 5px**: Significant spacing for severe reading difficulties

---

### 6. 💾 Persistent User Preferences

Save user settings automatically so they don't have to re-configure every visit.

**How it works:**

- Uses browser localStorage
- Saves on every setting change
- Restores on page load
- Works across all shop pages
- Private to each browser

**Saved Settings:**

- Font size level
- Contrast mode
- Line spacing value
- Letter spacing value

**Admin Configuration:**

- Enable/disable preference saving
- When disabled, settings reset on page refresh

**Privacy:**

- All data stored locally in user's browser
- No server-side tracking
- No cookies used
- GDPR friendly

---

### 7. 🔄 Reset Functionality

One-click reset to return all settings to default.

**User Controls:**

- Red "Reset All" button at bottom of toolbar
- Instantly reverts all changes
- Clears saved preferences (if enabled)

**What gets reset:**

- Font size → 100%
- Contrast → Normal
- Line spacing → 1.5x
- Letter spacing → 0px

---

## Technical Specifications

### Browser Support

- ✅ Chrome 60+
- ✅ Firefox 55+
- ✅ Safari 11+
- ✅ Edge 79+
- ✅ Opera 47+

### Performance

- Minimal JavaScript (~5KB minified)
- No external dependencies
- CSS-based transformations (GPU accelerated)
- No performance impact on page load

### Accessibility

- Full keyboard navigation support
- ARIA labels on all controls
- Screen reader friendly
- Meets WCAG 2.1 Level AA

### Mobile Support

- Touch-friendly buttons
- Responsive design
- Smaller UI on mobile screens
- Swipe-friendly sliders

---

## WCAG 2.1 Compliance

This plugin helps meet the following WCAG 2.1 Level AA success criteria:

| Criterion                 | Level | How Plugin Helps                                |
| ------------------------- | ----- | ----------------------------------------------- |
| 1.4.3 Contrast (Minimum)  | AA    | High contrast modes provide 7:1+ contrast ratio |
| 1.4.4 Resize text         | AA    | Font size can be increased up to 200%           |
| 1.4.8 Visual Presentation | AAA   | Line spacing and letter spacing controls        |
| 1.4.12 Text Spacing       | AA    | User can adjust spacing without loss of content |
| 2.1.1 Keyboard            | A     | All controls keyboard accessible                |
| 4.1.2 Name, Role, Value   | A     | Proper ARIA labels and roles                    |

---

## Use Cases

### For Users with Low Vision

1. Increase font size with A+ button
2. Enable High Contrast or Black on White mode
3. Settings save automatically for next visit

### For Users with Dyslexia

1. Increase line spacing to 2.0x or higher
2. Add letter spacing of 1-2px
3. Optionally increase font size slightly
4. Choose preferred contrast mode

### For Users with Color Blindness

1. Use Black on White or High Contrast mode
2. Removes reliance on color for information

### For Elderly Users

1. Increase font size significantly (30-50%)
2. Increase line spacing for easier reading
3. Simple, intuitive controls

### For Users with Light Sensitivity

1. High Contrast mode reduces bright areas
2. Yellow on Black reduces blue light
3. Helps with migraines and eye strain

---

## Best Practices for Shop Owners

### 1. Promote the Feature

Add a link in your footer or accessibility statement:

```html
<a href="#" onclick="document.getElementById('accessibilityToggle').click()"> Accessibility Options </a>
```

### 2. Test Thoroughly

- Test with different contrast modes
- Verify layouts don't break at maximum font size
- Check on mobile devices
- Test with actual users who need accessibility features

### 3. Combine with Other Efforts

- Use semantic HTML
- Provide alt text for images
- Ensure keyboard navigation works
- Write clear, simple content

### 4. Monitor Usage

While the plugin doesn't track users, you can:

- Survey customers about accessibility
- Ask for feedback on the features
- Make improvements based on needs

---

## Comparison with Alternatives

### Why choose AccessibilityTools?

| Feature           | AccessibilityTools | Browser Zoom      | Screen Reader |
| ----------------- | ------------------ | ----------------- | ------------- |
| Font size control | ✅ Granular        | ✅ All-or-nothing | ❌            |
| High contrast     | ✅ Multiple modes  | ❌                | ❌            |
| Line spacing      | ✅ Adjustable      | ❌                | ❌            |
| Letter spacing    | ✅ Adjustable      | ❌                | ❌            |
| Saves preferences | ✅ Yes             | ❌                | ✅ Yes        |
| Easy for users    | ✅ Very easy       | ✅ Easy           | ❌ Complex    |
| Layout preserved  | ✅ Yes             | ❌ Breaks layout  | ✅ Yes        |

---

## Future Enhancement Ideas

Potential features for future versions:

- 🌐 Multi-language support
- 🗣️ Text-to-speech integration
- 🖱️ Cursor size adjustment
- ⌨️ Keyboard navigation highlighting
- 🎯 Focus indicators enhancement
- 📱 Gesture controls for mobile
- 🎨 Custom color scheme builder
- 📊 Admin analytics dashboard

---

## Feedback & Support

We're committed to making this plugin better. If you have:

- Feature requests
- Bug reports
- Accessibility suggestions
- User feedback

Please share them through the plentymarkets forum or support channels.

---

**Remember:** Accessibility is not just about compliance—it's about making your shop welcoming to all potential customers. Every feature you enable is a step toward a more inclusive e-commerce experience.
