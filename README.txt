GREEN KSA – Sustainability & Vision 2030 (IS337 Project)
=========================================================
Technologies: PHP 8, MySQL/MariaDB, JavaScript, HTML5, CSS3

HOW TO RUN (XAMPP / WAMP / MAMP)
1. Start Apache and MySQL from the XAMPP control panel.
2. Copy the folder "green-ksa" into  C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin  ->  Import  ->  choose  database/green_ksa.sql  ->  Go.
   (This creates the database "green_ksa" with all tables and the seed data.)
4. If your MySQL user/password are not root/empty, edit includes/config.php.
5. Open  http://localhost/green-ksa/  in your browser.

HOW TO RUN WITH PHP'S BUILT-IN SERVER (alternative)
   cd green-ksa
   php -S localhost:8000
   then open http://localhost:8000/  (MySQL must be running and the SQL file imported).

TEST FLOW FOR THE DEMO
 1. Register  -> all fields validated in JavaScript and PHP, saved to MySQL (users, user_interests).
 2. Sign in with a wrong/unknown user -> "please register first" message.
 3. Sign in with a registered user -> welcome message + Survey page.
 4. Submit the survey (answers + star rating + comment) -> saved to survey_responses and feedback.
 5. Feedback page -> everybody's ratings/comments, average and distribution.
 6. AI Assistant -> chatbot "Najm" and personal recommendations.
 7. About Us -> developers' CV slideshow.

FILES
 index.php, green.php, about.php, register.php, login.php, logout.php, survey.php, feedback.php, assistant.php
 includes/  (config, db, functions incl. AI code, header, footer, developers data)
 api/       (chat.php, check_username.php)
 assets/    (css, js, img)
 database/green_ksa.sql
