# ForumClub

A web-based discussion platform where users can create topics, share ideas, ask questions, and interact through comments and replies.

## Features

- User registration and login
- Secure password hashing
- Create and delete topics
- Organize topics by category and post type
- Comment and reply to discussions
- Delete your own comments
- Responsive design
- Public access to read discussions
- Only authenticated users can create topics and comments

## Technologies Used

- HTML5
- CSS3
- Tailwind CSS
- JavaScript
- PHP
- MySQL
- PDO

## Database Setup

ForumClub requires a MySQL database to work correctly.

### 1. Create a Database

Open phpMyAdmin and create a new database named `forumclub_db`.

### 2. Configure the Database Connection

- Copy `db.example.php`.
- Rename the copied file to `db.php`.
- Open `db.php` and configure your database credentials.

### 3. Import the Database

- Open your database in phpMyAdmin.
- Select the **Import** tab.
- Choose the `database.sql` file.
- Click **Import** to create the required tables.

### 4. Run the Project

- Place the project folder inside your XAMPP `htdocs` directory.
- Start Apache and MySQL from the XAMPP Control Panel.
- Open the following address in your browser:

`http://localhost/ForumClub/`

## Security Note

The `db.php` file contains local database credentials and should not be uploaded to GitHub. Use `db.example.php` as a template instead.
