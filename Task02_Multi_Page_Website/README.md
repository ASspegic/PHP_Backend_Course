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

### Part 3 — Rewriting the Website Using Twig
- Installed Twig using Composer.
- Configured the Twig environment and template loader.
- Rewrote the existing website to use Twig templates.
- Created a general layout template (__layout.twig).
- Created a main page template (main.twig) inheriting from the general layout.
- Created an object page template (__object.twig) inheriting from the general layout.
- Implemented multi-level template inheritance for album pages.
- Created an image template (image.twig) inheriting from the object template.
- Created separate information templates for Desperado and BULLY.
- Used Twig for loops to display album links on the homepage.
- Used a Twig loop to generate navigation menu items dynamically.
- Implemented conditional expressions for active navigation states.
- Moved page rendering to Twig while keeping PHP responsible for routing and passing data to templates.
- Tested all routes and verified that the Twig implementation works correctly.

## Part 4 — Creating Controllers

In this part, the website was refactored to use controllers instead of handling all routing and page rendering directly inside `index.php`.

### What I Learned

- **Base Controller:** Created a base controller class to define common controller functionality.
- **Twig Base Controller:** Created a controller that handles Twig template rendering and provides shared context variables.
- **Controller Inheritance:** Used inheritance to avoid repeating code between related controllers.
- **Page Controllers:** Created separate controllers for the homepage, Desperado album, and BULLY album.
- **Image and Information Controllers:** Created specialized controllers for each album's image and information pages.
- **404 Controller:** Implemented a controller for handling pages that do not exist.
- **Routing:** Updated `index.php` to select and execute the appropriate controller based on the requested URL.

### Project Structure

```text
controllers/
├── BaseController.php
├── TwigBaseController.php
├── MainController.php
├── DesperadoController.php
├── DesperadoImageController.php
├── DesperadoInfoController.php
├── BullyController.php
├── BullyImageController.php
├── BullyInfoController.php
└── Controller404.php

templates/
└── 404.twig
```

### Testing

Tested all website routes successfully:

- Homepage
- Desperado page, image, and information
- BULLY page, image, and information
- 404 error page

Verified that invalid URLs return the correct HTTP status code: `404 Not Found`.

**Status: Completed**

## Result
Successfully developed and tested a multi-page music albums website using PHP, Nginx, Composer, and Twig. The project includes dynamic routing, reusable templates, template inheritance, and dynamic navigation.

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