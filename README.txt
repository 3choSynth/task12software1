Name: Drew Baker
Student ID: 903 050 088
Repo: https://github.com/3choSynth/task12software1

A simple PHP + MySQL login system using sessions and hashed passwords. You can
log in with a valid account, view a protected dashboard page, and log out.

login.php     -> login form + checks username/password against the database
dashboard.php -> main page after logging in (blocks access if not logged in)
logout.php    -> ends the session and sends you back to login.php
README.txt    -> setup steps and test login info

1. Put this folder inside XAMPP's `htdocs` folder (C:\xampp\htdocs\task12software1).
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Go to http://localhost/phpmyadmin and create a database called `user_auth`.
4. Run this SQL in `user_auth` to set up the table and test user:

   CREATE TABLE users (
       id INT(11) AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL UNIQUE,
       password_hash VARCHAR(255) NOT NULL
   );

   INSERT INTO users (username, password_hash)
   VALUES ('Drew Baker', '$2y$10$6.5cedbYaifHb3UkV6idH.cIoOaAXVGg.Vv0LbW88wynfVRCXIbRO');

5. Open http://localhost/task12software1/login.php in browser.

Test Login Info:
Username: Drew Baker
Password: password123

Reflection: 

- I found the most challenging aspect to be getting the password hash to work correctly on the login page. 
  In addition, I also felt a challenge readjusting to php after not using it for a while.