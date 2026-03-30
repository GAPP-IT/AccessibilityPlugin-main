![plentymarkets Logo](http://www.plentymarkets.eu/layout/pm/images/logo/plentymarkets-logo.jpg)

# Accessibility Tools Plugin

This is the **AccessibilityTools** plugin for plentymarkets. This plugin provides comprehensive accessibility features to make your online shop more accessible to users with visual impairments and reading difficulties.

## Features

✅ **Font Size Adjustment** - Increase or decrease text size up to 50%  
✅ **High Contrast Modes** - Multiple contrast schemes for better visibility:

- Normal mode
- High contrast (white on black)
- Yellow on black
- Black on white

✅ **Line Spacing Control** - Adjustable line height for improved readability  
✅ **Letter Spacing Control** - Adjustable character spacing  
✅ **Persistent Settings** - User preferences saved in browser localStorage  
✅ **Responsive Design** - Works on desktop and mobile devices  
✅ **Configurable** - Full admin control over enabled features and positioning  
✅ **WCAG Compliant** - Helps meet accessibility standards

## Requirements

This is a plugin for [plentymarkets 7](https://www.plentymarkets.com). A layout plugin is required in order to integrate this plugin in your online store. We recommend using the plentymarkets plugin [Ceres](https://github.com/plentymarkets/plugin-ceres).

## Installing

For detailed information about plugin provisioning refer to [plentymarkets developers](https://developers.plentymarkets.com/dev-doc/basics#plugin-provisioning).

## Configuration

After installing the plugin, navigate to **Plugins » Plugin overview » AccessibilityTools » Configuration** to customize:

- **Enable/Disable Toolbar** - Turn the accessibility toolbar on or off
- **Toolbar Position** - Choose from bottom-right, bottom-left, top-right, or top-left
- **Maximum Font Increase** - Set the maximum allowed font size increase
- **Enable/Disable Features** - Control which accessibility features are available
- **Save User Preferences** - Allow users' settings to persist across sessions

## Integration

To display the accessibility toolbar in your shop, you need to add the container to your template:

1. Go to **CMS » Container links**
2. Select the **AccessibilityTools** plugin
3. Link the container **Accessibility Tools** to a position in your template (recommended: **Template: Footer** or **Template: Header**)

## Usage

Once integrated, your customers will see an accessibility button (♿) on their screen. Clicking it reveals:

- **Font Size Controls**: A- and A+ buttons to decrease/increase text size
- **Contrast Options**: Switch between different color schemes
- **Line Spacing Slider**: Adjust space between lines
- **Letter Spacing Slider**: Adjust space between characters
- **Reset Button**: Return all settings to default

Settings are automatically saved and restored when the user returns to your shop.

## For Developers

### File Structure

```
AccessibilityTools/
├── config.json                          # Plugin configuration
├── plugin.json                          # Plugin metadata
├── src/
│   ├── Containers/
│   │   └── AccessibilityToolsContainer.php
│   └── Providers/
│       └── AccessibilityToolsServiceProvider.php
└── resources/
    └── views/
        └── content/
            └── AccessibilityToolbar.twig
```

### Customization

You can customize the appearance by modifying the CSS in `AccessibilityToolbar.twig`. The toolbar uses CSS custom properties for easy theming:

```css
:root {
  --accessibility-font-increase: 0%;
  --accessibility-line-spacing: 1.5;
  --accessibility-letter-spacing: 0px;
}
```

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 11+
- Edge 79+
- Opera 47+

## License

This project is licensed under the GNU AFFERO GENERAL PUBLIC LICENSE - see the [LICENSE.md](/LICENSE.md) file for details.

## Support

For questions and support, please visit the [plentymarkets forum](https://forum.plentymarkets.com/).
