# Task 02 — Creating a Multi-Page Website

## Objective
Create a simple multi-page website using PHP and Nginx, with a chosen theme and separate pages for different examples.

## Environment
- Laragon 6.0.0
- PHP 8.1.10
- Nginx 1.22.0
- HTML and CSS
- Visual Studio Code

## Completed Work

### Part 1 — Multi-Page Website
- Installed and configured Nginx 1.22.0 through Laragon.
- Configured the Nginx document root to use the project's `public` directory.
- Modified the Nginx configuration template to enable URL routing and disable directory listing.
- Created a multi-page website using PHP.
- Used `$_SERVER["REQUEST_URI"]` to identify the requested URL.
- Implemented page routing with conditional statements (`if` / `elseif`).
- Used PHP `require` statements to include the appropriate view files.
- Separated public files from private view files.
- Created a navigation bar with links to the website pages.
- Added a homepage with links to the two album pages.
- Created two album pages:
  - Desperado — Stormy
  - BULLY — Ye
- Added album cover images and descriptions.
- Styled the album pages using custom CSS and Flexbox.
- Tested the website routes and verified that the views directory cannot be accessed directly.

### Part 2 — Additional Pages and Navigation
- Created separate pages for album pictures and descriptions.
- Separated picture and description content into individual PHP files.
- Used `require` statements to load the appropriate content based on the requested URL.
- Added Picture and Description navigation links to both album pages.
- Used `preg_match()` to handle additional URL paths.
- Added links to all four additional pages on the homepage.
- Implemented dynamic active navigation states using PHP and Bootstrap nav-pills.
- Tested all additional routes and verified that the correct navigation item is highlighted.

## Result
Successfully created and tested a multi-page music albums website.

## Screenshots
### Homepage
![Homepage](screenshots/homepage.jpg)

### Desperado
![Desperado](screenshots/desperadotst.jpg)

### BULLY
![BULLY](screenshots/bullytst.jpg)

### Direct access to private views

Attempt to access `views/bully.php` directly:

![Access denied](screenshots/notfound.jpg)