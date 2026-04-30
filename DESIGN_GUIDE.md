# Visual Design Guide & Component Reference

## 🎨 Design System

### Color Palette

```
Primary Colors:
  Indigo-600: #4F46E5 (Main action color)
  Indigo-500: #6366F1 (Hover state)
  
Success Colors:
  Green-600: #16A34A (Success, cleared)
  Green-100: #DCFCE7 (Success background)
  
Warning Colors:
  Yellow-600: #CA8A04 (Pending)
  Yellow-100: #FEFCE8 (Warning background)
  
Error Colors:
  Red-600: #DC2626 (Not cleared)
  Red-100: #FEE2E2 (Error background)
  
Neutral Colors:
  Gray-900: #111827 (Text, dark mode)
  Gray-50: #F9FAFB (Background, light mode)
```

### Typography

```
Font Family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Oxygen", "Ubuntu", "Cantarell", sans-serif

Sizes:
  H1: 36-48px, Bold (2.25-3rem)
  H2: 28-32px, Bold (1.875-2rem)
  H3: 20-24px, Bold (1.25-1.5rem)
  Body: 14-16px, Regular (0.875-1rem)
  Small: 12-14px, Regular (0.75-0.875rem)

Weights:
  Bold: 700 (Headings, labels)
  Semibold: 600 (Subheadings, buttons)
  Regular: 400 (Body text)
```

### Spacing Scale

```
Spacing: (multiples of 0.25rem = 4px)
  xs: 0.5rem   (8px)
  sm: 1rem     (16px)
  md: 1.5rem   (24px)
  lg: 2rem     (32px)
  xl: 2.5rem   (40px)
  2xl: 3rem    (48px)
```

### Border Radius

```
sm: 0.375rem  (6px)
md: 0.5rem    (8px)
lg: 0.75rem   (12px)
xl: 1rem      (16px)
2xl: 1.5rem   (24px)
```

---

## 🎯 Component Showcase

### Button States

**Primary Button** (Indigo)
```html
<!-- Default -->
<button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg">
  Action
</button>

<!-- Dark Mode -->
<button class="dark:bg-indigo-500 dark:hover:bg-indigo-600">
  Action
</button>

<!-- Disabled -->
<button disabled class="opacity-50 cursor-not-allowed">
  Disabled
</button>
```

**Status Badges**
```html
<!-- Cleared (Green) -->
<span class="bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 px-3 py-1 rounded-full text-sm font-semibold">
  ✓ Cleared
</span>

<!-- Pending (Yellow) -->
<span class="bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300">
  ⏳ Pending
</span>

<!-- Not Cleared (Red) -->
<span class="bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300">
  ✗ Not Cleared
</span>
```

### Form Inputs

**Text Input**
```html
<input 
  type="text" 
  class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
         focus:outline-none focus:ring-2 focus:ring-indigo-500 
         dark:bg-gray-700 dark:text-white 
         transition-colors"
  placeholder="Enter text"
>
```

**Select Dropdown**
```html
<select class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
             dark:bg-gray-700 dark:text-white 
             focus:outline-none focus:ring-2 focus:ring-indigo-500">
  <option>Option 1</option>
  <option>Option 2</option>
</select>
```

**Form Label**
```html
<label class="block text-sm font-semibold text-gray-600 dark:text-gray-400 mb-2">
  Label Text
</label>
```

### Cards

**Information Card**
```html
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 
           border border-gray-200 dark:border-gray-700">
  <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
    Card Title
  </h3>
  <!-- Content -->
</div>
```

**Status Card**
```html
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 
           border-l-4 border-indigo-500">
  <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
    123
  </div>
  <p class="text-gray-600 dark:text-gray-400">
    Card Label
  </p>
</div>
```

**Alert/Message Box**
```html
<!-- Success Alert -->
<div class="p-4 bg-green-50 dark:bg-green-900/30 
           border border-green-200 dark:border-green-700 
           text-green-800 dark:text-green-300 rounded-lg">
  <p class="font-semibold">Success</p>
  <p class="text-sm">Your action was successful.</p>
</div>

<!-- Error Alert -->
<div class="p-4 bg-red-50 dark:bg-red-900/30 
           border border-red-200 dark:border-red-700 
           text-red-800 dark:text-red-300 rounded-lg">
  <p class="font-semibold">Error</p>
  <p class="text-sm">Something went wrong.</p>
</div>
```

### Tables

**Responsive Data Table**
```html
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
  <table class="w-full">
    <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200">
      <tr>
        <th class="px-6 py-4 text-left text-sm font-semibold 
                  text-gray-900 dark:text-white">
          Column Header
        </th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
        <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
          Data
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Modals

**Modal Container**
```html
<div class="fixed inset-0 bg-black/50 dark:bg-black/70 hidden z-50 
           flex items-center justify-center p-4">
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl 
             max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <!-- Modal Content -->
  </div>
</div>
```

### Page Sections

**Hero Section**
```html
<div class="text-center mb-16">
  <h1 class="text-5xl md:text-6xl font-bold mb-6 text-gray-900 dark:text-white">
    Headline
  </h1>
  <p class="text-xl text-gray-600 dark:text-gray-300 max-w-2xl mx-auto mb-8">
    Subtitle or description.
  </p>
</div>
```

**Feature Grid**
```html
<div class="grid md:grid-cols-3 gap-8">
  <!-- Feature cards -->
</div>
```

---

## 📐 Layout Patterns

### Container
```html
<div class="container mx-auto px-4 py-12">
  <!-- Content -->
</div>
```

### Responsive Grid
```html
<!-- 1 column on mobile, 2 on tablet, 3 on desktop -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
  <!-- Items -->
</div>
```

### Flex Layout
```html
<div class="flex gap-4 items-center justify-between">
  <!-- Items -->
</div>
```

---

## 🎬 Animations & Effects

### Hover Transform
```html
<button class="transform hover:scale-105 active:scale-95 transition-transform">
  Button
</button>
```

### Fade In/Out
```html
<div class="transition-colors hover:text-indigo-600">
  Link
</div>
```

### Shadow Effects
```html
<!-- Light Shadow -->
<div class="shadow-md"></div>

<!-- Medium Shadow -->
<div class="shadow-lg"></div>

<!-- Heavy Shadow (modals) -->
<div class="shadow-2xl"></div>
```

### Bounce Animation
```html
<div class="animate-bounce">
  ✅
</div>
```

---

## 🌙 Dark Mode Classes

Key pattern: Add `dark:` prefix for dark mode styles

```html
<!-- Light mode: bg-white, Dark mode: dark:bg-gray-800 -->
<div class="bg-white dark:bg-gray-800">
  <!-- Light: text-gray-900, Dark: dark:text-white -->
  <p class="text-gray-900 dark:text-white">Text</p>
  
  <!-- Light: bg-blue-50, Dark: dark:bg-blue-900/30 -->
  <div class="bg-blue-50 dark:bg-blue-900/30">
    Alert
  </div>
</div>
```

---

## 📱 Responsive Breakpoints

```
sm: 640px
md: 768px   ← Main breakpoint for tablet
lg: 1024px  ← Main breakpoint for desktop
xl: 1280px
2xl: 1536px
```

### Usage:
```html
<div class="text-lg md:text-2xl lg:text-3xl">
  <!-- Large on mobile, XL on tablet, 3XL on desktop -->
</div>

<div class="md:grid-cols-2 lg:grid-cols-3">
  <!-- Stacked on mobile, 2 cols on tablet, 3 cols on desktop -->
</div>
```

---

## ✨ Special Effects

### Gradient Background
```html
<div class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 
           dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
  Content
</div>
```

### Gradient Text (requires vendor prefixes)
```html
<h1 class="bg-gradient-to-r from-blue-600 to-purple-600 
          -webkit-background-clip text -webkit-text-fill-color transparent">
  Gradient Text
</h1>
```

### Card Hover Effect (in components)
```html
<div class="card-hover transition-all 
           hover:transform hover:translate-y-[-8px] 
           hover:shadow-2xl">
  Hoverable Card
</div>
```

---

## 🎨 Before & After Examples

### Login Page
**Before**: Plain unstyled HTML form
**After**: Modern gradient background, styled inputs, error messages, responsive design

### Admin Dashboard
**Before**: Raw table with inline forms
**After**: Statistics cards, modern table, modal-based updates, color-coded status

### Report Page
**Before**: Unstyled table, bare layout
**After**: Professional design, color-coded status, department details, print support

### Overall
**Before**: Inconsistent styling, no responsive design, dark appearance
**After**: Beautiful design, fully responsive, dark mode support, professional appearance

---

## 🔧 Tailwind CSS Configuration

```javascript
tailwind.config = {
  darkMode: 'class'  // class-based dark mode
}
```

Used via:
```html
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class'
  }
</script>
```

---

## 💾 CSS Customization

To customize colors, spacing, or other values, modify `tailwind.config` in HTML `<head>`:

```javascript
tailwind.config = {
  theme: {
    extend: {
      colors: {
        'custom': '#FF00FF'
      },
      spacing: {
        'custom': '999px'
      }
    }
  },
  darkMode: 'class'
}
```

---

## 🎓 Learning Tailwind CSS

Key Concepts:
- Utility-first CSS framework
- Composable classes
- Responsive prefixes (md:, lg:, etc.)
- Dark mode with `dark:` prefix
- No CSS to write, just use classes

Example:
```html
<!-- Create rounded card with padding and shadow -->
<div class="rounded-lg p-6 shadow-lg">
  <!-- Responsive text sizing -->
  <h2 class="text-lg md:text-2xl font-bold">
    Heading
  </h2>
</div>
```

---

## 📚 Resources Used

- **Tailwind CSS** - Utility-first CSS framework
- **Bootstrap Grid** - Responsive layouts
- **Material Design** - Color system and principles
- **Web Accessibility** - WCAG AA+ contrast ratios
- **Mobile-First Design** - Start with mobile, enhance on desktop

---

**Version**: 2.0
**Last Updated**: April 2024
**Status**: Production Ready ✅
