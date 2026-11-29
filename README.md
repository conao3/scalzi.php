<p align="center"><img src="docs/assets/banner.png" alt="Scalzi: A simple single-column WordPress theme for blogs and personal sites" width="880"></p>
<p align="center"><strong>A simple single-column WordPress theme for blogs and personal sites</strong></p>
<p align="center"><a href="https://github.com/conao3/scalzi.php/stargazers"><img src="https://img.shields.io/github/stars/conao3/scalzi.php?style=flat" alt="GitHub stars"></a></p>
<p align="center"><a href="#overview">Overview</a> | <a href="#features">Features</a> | <a href="#installation">Installation</a> | <a href="#license">License</a></p>
<h1>Scalzi</h1>

A lightweight single-column WordPress theme for blogs and personal websites.

## Overview

Scalzi shows the header, the posts, and the widget area in one column, with the browser's default fonts and colors on a light gray background. It's a small base for your own styling.

## Screenshot

The home page, shown with sample data:

<img src="images/home.png" width="837" alt="Scalzi home page listing three sample posts">

## Features

- Single-column layout with a widget area below the posts
- Shortcodes for columns, message boxes, and drop caps. They output HTML with class names, and the theme has no styles for those classes
- FancyBox scripts for image links, without the FancyBox stylesheet
- Sticky post support
- Threaded comments on posts

## Requirements

- WordPress 4.0 or higher
- PHP 5.6 or higher
- Node.js (for development)

## Installation

1. Download or clone this repository
2. Upload the theme folder to `wp-content/themes/`
3. Activate the theme from the WordPress admin panel under Appearance > Themes

## Development Setup

Install dependencies:

```bash
npm install
```

Build assets with Gulp:

```bash
gulp
```

The build system includes:
- Stylus preprocessing
- CSS autoprefixing and minification
- JavaScript bundling with Webpack
- Live reload via BrowserSync

Gulp writes to `build/`. The theme loads its styles and scripts from `style.css`, `css/`, and `js/`, so the files in `build/` don't change how the theme looks.

## Project Structure

```
scalzi/
├── build/          # Compiled assets
├── content/        # Content templates
├── css/            # Stylesheets
├── gulp/           # Gulp task definitions
├── inc/            # Theme includes and utilities
├── js/             # JavaScript files
├── src/            # Source files
├── functions.php   # Theme functions
├── header.php      # Header template
├── footer.php      # Footer template
├── sidebar.php     # Sidebar template
├── index.php       # Main template
└── style.css       # Theme metadata
```

## License

This project is licensed under the GPL v3.0 License. See the [LICENSE](https://www.gnu.org/licenses/gpl-3.0.en.html) for details.

## Author

Naoya Yamashita ([@conao3](https://github.com/conao3))
