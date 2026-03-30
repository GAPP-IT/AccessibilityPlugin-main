# Changelog

All notable changes to the AccessibilityTools plugin will be documented in this file.

## [1.0.0] - 2025-10-16

### 🎉 Initial Release - Complete Transformation from Placeholder Plugin

This release marks the complete transformation of the Placeholder template plugin into a comprehensive accessibility solution.

### ✨ Added Features

#### Core Accessibility Features

- **Font Size Adjustment**: Increase/decrease text size by 10% increments (up to configurable maximum)
- **Multiple Contrast Modes**:
  - High Contrast (white on black)
  - Yellow on Black
  - Black on White
  - Normal mode
- **Line Spacing Control**: Adjustable from 1.0x to 3.0x via slider
- **Letter Spacing Control**: Adjustable from 0px to 5px via slider
- **Persistent Settings**: User preferences saved in browser localStorage
- **Reset Functionality**: One-click reset to default settings

#### User Interface

- Floating accessibility toolbar with minimize/expand capability
- Wheelchair icon (♿) button for instant recognition
- Responsive design for desktop and mobile
- Real-time visual feedback for all adjustments
- Clean, modern UI with smooth transitions

#### Admin Features

- Comprehensive configuration panel with 8 settings
- Configurable toolbar position (4 options)
- Toggle individual features on/off
- Set maximum font size increase limit
- Enable/disable preference saving

### 🔧 Configuration Options

1. **Enable Accessibility Toolbar** - Master on/off switch
2. **Toolbar Position** - Choose from 4 corner positions
3. **Default Font Size Increase** - Starting percentage
4. **Maximum Font Size Increase** - Limit for safety
5. **Enable High Contrast Mode** - Toggle contrast options
6. **Enable Line Spacing** - Toggle line spacing control
7. **Enable Letter Spacing** - Toggle letter spacing control
8. **Save User Preferences** - Toggle localStorage saving

### 📚 Documentation

- **README.md** - Complete plugin overview and features
- **INSTALLATION_GUIDE.md** - Step-by-step setup instructions
- **FEATURES.md** - Detailed feature documentation
- **QUICK_REFERENCE.md** - Quick reference for users and admins
- **CHANGELOG.md** - This file

### 🏗️ Technical Implementation

#### Changed Files

- `plugin.json` - Updated namespace and metadata
- `config.json` - Added 8 accessibility configuration options
- `src/Providers/PlaceholderServiceProvider.php` → `AccessibilityToolsServiceProvider.php`
- `src/Containers/PlaceholderContainer.php` → `AccessibilityToolsContainer.php`
- `resources/views/content/Placeholder.twig` → `AccessibilityToolbar.twig`

#### New Files

- Complete accessibility toolbar with HTML, CSS, and JavaScript
- Comprehensive documentation suite
- Installation and configuration guides

### 🎯 WCAG Compliance

Helps meet the following WCAG 2.1 criteria:

- **1.4.3** Contrast (Minimum) - Level AA
- **1.4.4** Resize text - Level AA
- **1.4.8** Visual Presentation - Level AAA
- **1.4.12** Text Spacing - Level AA
- **2.1.1** Keyboard - Level A
- **4.1.2** Name, Role, Value - Level A

### 🌐 Browser Support

- Chrome 60+
- Firefox 55+
- Safari 11+
- Edge 79+
- Opera 47+

### 📱 Mobile Support

- Fully responsive design
- Touch-friendly controls
- Optimized for small screens
- Maintains functionality on all devices

### 🔐 Privacy & Security

- No server-side tracking
- No cookies used
- All data stored locally in user's browser
- GDPR compliant
- No external dependencies

### 🎨 Customization

- CSS variables for easy theming
- Configurable colors and positioning
- Extensible architecture for future enhancements

### 📦 Package Information

- **Name**: AccessibilityTools
- **Namespace**: AccessibilityTools
- **Type**: template
- **Author**: plentymarkets GmbH
- **License**: GNU AGPL
- **Compatibility**: plentymarkets 7+

### 🙏 Credits

Transformed from the plentymarkets Placeholder plugin template into a comprehensive accessibility solution designed to make e-commerce more inclusive for all users.

---

## Future Roadmap

### Planned for v1.1.0

- [ ] Multi-language support for toolbar
- [ ] Additional color scheme options
- [ ] Keyboard shortcuts for quick access
- [ ] Animation reduction toggle (for motion sensitivity)
- [ ] Focus indicator enhancement

### Planned for v1.2.0

- [ ] Text-to-speech integration
- [ ] Reading mask/ruler feature
- [ ] Cursor size adjustment
- [ ] Admin analytics dashboard

### Under Consideration

- [ ] Custom color scheme builder
- [ ] Dyslexia-friendly font option
- [ ] Link highlighting mode
- [ ] Image description overlay
- [ ] Simplified language mode

---

**Note**: Version numbers follow [Semantic Versioning](https://semver.org/).

[1.0.0]: https://github.com/plentymarkets/plugin-tutorial-template-container/releases/tag/v1.0.0
