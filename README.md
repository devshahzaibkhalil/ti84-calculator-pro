# TI-84 Calculator Pro - WordPress Plugin Installation Guide

## 📦 Package Contents

This complete WordPress plugin includes:
- Full TI-84 calculator emulation
- All calculator functions (arithmetic, trigonometry, logarithms, etc.)
- Graphing capabilities
- Statistical functions
- Programming features
- Variable storage
- Multiple display modes

---

## 🚀 Installation Instructions

### Step 1: Upload the Plugin

1. **Download** the `ti84-calculator-plugin` folder
2. **Compress** the entire folder into a ZIP file:
   - Right-click the folder → "Compress" (Mac) or "Send to → Compressed folder" (Windows)
   - Name it: `ti84-calculator-plugin.zip`

3. **Upload to WordPress**:
   - Go to your WordPress Dashboard
   - Navigate to: **Plugins → Add New**
   - Click **Upload Plugin** button at the top
   - Choose the `ti84-calculator-plugin.zip` file
   - Click **Install Now**

### Step 2: Activate the Plugin

1. After installation completes, click **Activate Plugin**
2. You should see "TI-84 Calculator Pro" in your plugins list

---

## 📝 How to Use the Calculator

### Adding to a Page or Post

Simply add this shortcode wherever you want the calculator to appear:

```
[ti84_calculator]
```

### Shortcode Options

You can customize the calculator appearance:

```
[ti84_calculator theme="blue"]
```

Available themes:
- `theme="blue"` - Classic blue TI-84 (default)
- `theme="black"` - Sleek black edition
- `theme="silver"` - Silver/gray variant

### Examples

**In a Page:**
```
<h2>TI-84 Calculator</h2>
<p>Use this calculator for your math homework!</p>
[ti84_calculator]
```

**In a Post:**
```
Here's a full-featured graphing calculator:
[ti84_calculator theme="black"]
```

**In a Sidebar Widget:**
1. Go to **Appearance → Widgets**
2. Add a "Shortcode" widget
3. Enter: `[ti84_calculator]`

---

## 🎮 Calculator Features & How to Use

### Basic Calculations

1. **Simple Math**: Click numbers and operators (+, -, ×, ÷)
2. **Press ENTER** to calculate
3. **DEL** to delete last character
4. **CLEAR** to clear everything

### Advanced Functions

#### Trigonometry
- **SIN, COS, TAN**: Trigonometric functions
- **2nd + SIN/COS/TAN**: Inverse trig functions (arcsin, arccos, arctan)
- Default mode is DEGREES (press MODE to change to RADIANS)

#### Logarithms & Exponentials
- **LOG**: Base 10 logarithm
- **LN**: Natural logarithm
- **2nd + LOG**: 10^x
- **2nd + LN**: e^x

#### Powers & Roots
- **^**: Power function (e.g., 2^3)
- **x²**: Square function
- **2nd + x²**: Square root

### Graphing Functions

1. **Press Y=** to enter function editor
2. **Type function** using X variable (press X,T,θ,n key)
   - Example: X^2 (for y = x²)
   - Example: sin(X) (for y = sin(x))
3. **Press GRAPH** to display the graph
4. **Press WINDOW** to adjust viewing window
5. **Press ZOOM** for quick zoom options

#### Window Settings (WINDOW key)
- Xmin: Minimum x value (-10 default)
- Xmax: Maximum x value (10 default)
- Ymin: Minimum y value (-10 default)
- Ymax: Maximum y value (10 default)

### Variable Storage

1. **Enter value** (e.g., 42)
2. **Press STO►** (shows →)
3. **Type variable name** using ALPHA + letter
4. **Press ENTER**
5. **Use variable** in calculations by typing its name

Example:
```
42→A
A×2
Result: 84
```

### Statistical Functions

1. **Press STAT**
2. **Edit lists**: Enter data in L1, L2, etc.
3. **CALC menu**: Calculate statistics
   - Mean, median, standard deviation
   - Linear regression
   - And more!

### Mode Settings

Press **MODE** to change calculator settings:
- DEGREE/RADIAN mode for trig functions
- Display mode
- Number format

---

## 💡 Example Calculations

### Basic Examples
```
5 + 3 × 2 = 11
(5 + 3) × 2 = 16
2^10 = 1024
√16 = 4
```

### Advanced Examples
```
sin(30) = 0.5 (in degree mode)
log(100) = 2
ln(e) = 1
3^(1/2) = 1.732...
```

### Graphing Example
```
Y1 = X^2
Y2 = 2X + 1
Y3 = sin(X)
```
Press GRAPH to see all functions plotted

---

## 🎨 Customization

### Custom Styling

You can modify the appearance by editing `/css/ti84-calculator.css` in the plugin folder.

Key CSS classes:
- `.ti84-calculator` - Main calculator container
- `.ti84-screen` - Calculator screen
- `.ti84-keypad` - Keypad area
- `.key` - Individual keys

### Theme Colors

Edit the theme gradients in the CSS:
```css
.ti84-calculator-container[data-theme="blue"] .ti84-calculator {
    background: linear-gradient(145deg, #1e3c72, #2a5298);
}
```

---

## ⌨️ Keyboard Shortcuts

The calculator supports extensive keyboard input for faster calculations:

### Number and Operators
- **0-9**: Number keys
- **+, -, *, /**: Math operators
- **Enter**: Calculate (ENTER button)
- **Backspace** or **Delete**: Delete last character (DEL)
- **Escape** or **C**: Clear everything (CLEAR)
- **( )**: Parentheses
- **^**: Power
- **.**: Decimal point
- **,**: Comma

### Functions (Letter Keys)
- **S**: SIN function
- **O**: COS function (O for cOsine)
- **T**: TAN function
- **L**: LOG function
- **N**: LN function (Natural log)
- **R**: Square root
- **Q**: x² (square)
- **X**: Insert X variable
- **P**: Insert π (pi)

### Navigation
- **Arrow keys** (←, →, ↑, ↓): Navigate
- **Enter**: Execute calculation
- **Escape**: Clear/Exit

### Special Functions
- **G**: Open GRAPH
- **Y**: Open Y= editor
- **W**: Open WINDOW settings
- **Z**: Open ZOOM menu
- **M**: Open MODE menu
- **A**: Activate ALPHA mode

**Pro Tip:** Press any key and watch the corresponding button light up on screen!

---

## 🔧 Troubleshooting

### Calculator not displaying?
1. Check that the plugin is activated
2. Verify the shortcode is correct: `[ti84_calculator]`
3. Clear your browser cache
4. Check browser console for JavaScript errors

### Buttons not responding?
1. Make sure JavaScript is enabled in your browser
2. Check for JavaScript conflicts with other plugins
3. Try deactivating other plugins temporarily

### Math.js library not loading?
The plugin uses Math.js CDN. If blocked:
1. Check your site's Content Security Policy
2. Ensure CDN access is allowed
3. Internet connection is required for full functionality

### Styling issues?
1. Clear WordPress cache
2. Clear browser cache
3. Check for CSS conflicts with your theme
4. Try using a different theme option in the shortcode

---

## 📱 Mobile Responsiveness

The calculator is fully responsive and works on:
- Desktop computers
- Tablets
- Smartphones

On smaller screens, the calculator automatically scales to fit.

---

## 🔐 Security

The plugin includes:
- Input sanitization
- XSS protection
- Direct file access prevention
- WordPress security best practices

---

## 🆘 Support & Updates

### Need Help?
- Check this README first
- Test in different browsers
- Disable other plugins to check for conflicts

### Feature Requests
This is a complete TI-84 emulation with all major features including:
✅ All arithmetic operations
✅ Trigonometric functions
✅ Logarithms and exponentials
✅ Graphing capabilities
✅ Statistical functions
✅ Variable storage
✅ Multiple display modes
✅ Keyboard support

---

## 📄 License

GPL v2 or later

---

## 🎓 Educational Use

This calculator is perfect for:
- Math homework help pages
- Educational websites
- Tutoring platforms
- Online courses
- Study resource sites
- STEM education blogs

---

## 📊 Performance

The calculator is optimized for:
- Fast loading
- Smooth animations
- Efficient calculations
- Low memory usage
- Mobile performance

---

## 🌟 Quick Start Checklist

- [ ] Download and extract the plugin folder
- [ ] Zip the `ti84-calculator-plugin` folder
- [ ] Upload to WordPress (Plugins → Add New → Upload)
- [ ] Activate the plugin
- [ ] Add `[ti84_calculator]` to any page or post
- [ ] Test the calculator
- [ ] Customize theme if desired
- [ ] Enjoy!

---

**That's it! Your TI-84 calculator is ready to use.**

For the complete TI-84 experience, all features are available through the calculator interface. Use the function keys at the top and the menu system to access advanced features.

Happy calculating! 🧮
