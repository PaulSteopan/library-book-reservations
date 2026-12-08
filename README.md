# Library Book Reservation Website

A simple library website I built for my Web Development assignment
It is made with PHP and MySQL and runs on XAMPP

With this site a user can
- register and log in
- search for books by title author or category
- reserve a book that is available
- see their reserved books and remove a reservation

## What you need

- XAMPP with Apache and MySQL running
- A web browser

## How to run it

1. Download this project and put the folder inside your XAMPP htdocs folder
2. Open XAMPP and start Apache and MySQL
3. Go to phpMyAdmin at http://localhost/phpmyadmin
4. Create a new database called LibraryDb
5. Click LibraryDb then open the Import tab and choose the library.sql file from this project then click Import
6. Open http://localhost/your-folder-name/login.php in your browser

Change your-folder-name to whatever you called the project folder

## Database

The database is called LibraryDb and has four tables

- Users holds the login and contact details
- Books holds the books and whether they are reserved
- Categories holds the book categories
- Reservations holds which user reserved which book and the date

The database settings are all in config.php so if your MySQL password is different change it there

## The pages

| File | What it does |
|---|---|
| login.php | Log in |
| register.php | Create a new account |
| logout.php | Log out |
| index.php | Home page |
| search.php | Search for books with 5 results per page |
| reserve.php | Reserve a book |
| reserved.php | See your reserved books |
| remove.php | Remove a reservation |
| config.php | Database settings |
| header.php and footer.php | The top and bottom of every page |
| style.css | The design of the site |
