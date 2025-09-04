# 📸 Photo Gallery – Web Applications 

## Overview
This project is a **photo gallery web application** implemented in **PHP** following the **MVC architecture** as a part of **Web Applications** classes at **Gdańsk University of Technology**. It allows users to **upload, store, and view photos** as well as **register, log in, and log out**. Uploaded photos are stored on the server and displayed as **thumbnails with pagination**, and clicking a thumbnail opens the full-size image with a **watermark** applied.  

Users can add metadata (**title, author**) to photos, which is stored in **MongoDB** and displayed in the gallery. Logged-in users have their usernames automatically assigned as authors when uploading photos. The application also allows users to **select photos and save them in a session**, similar to a shopping cart, for later viewing or removal.  

The project follows a **functional MVC pattern**, with a front controller handling routing, controllers managing business logic, models handling database operations, and views rendering HTML. This ensures a clear separation of concerns and maintainable code.  

The `/images` directory stores all uploaded files (originals, watermarked, and thumbnails). The application uses **PHP GD** for image processing and supports only **PNG/JPG files under 1 MB** with proper validation messages.  


---
