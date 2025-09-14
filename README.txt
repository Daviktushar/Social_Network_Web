Social Network - Setup Guide

1. Copy the folder 'social_network' into your XAMPP htdocs directory, for example:
   C:\xampp\htdocs\social_network

2. Start Apache and MySQL from XAMPP Control Panel.

3. Open phpMyAdmin: http://localhost/phpmyadmin
   - Create a new database named: social_network
   - Import the file social_network.sql (or run it directly).

4. Visit the project in your browser:
   http://localhost/social_network/

5. Demo login:
   Email: demo@social.com
   Password: demo123

Notes:
- Uploads (profile pictures and post images) are stored in the 'upload' folder.
- AJAX endpoints are in the 'ajax' folder.
- If you face permission issues with uploads, ensure the 'upload' folder is writable by the server.
