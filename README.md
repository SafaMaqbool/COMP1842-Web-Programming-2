# COMP1842 Web Programming 2 – Lab Code

Starter and final code for the **12 guided lab tasks** of COMP1842 Web Programming 2.
The step-by-step lab guides are in the printed **Lab Course Pack** (in the library) and on your module page.
This repository holds the code that goes with them.

> **All the starter files for the labs are here.** If you missed a class or fell behind, take the
> starter code for the lab, and you can begin straight away.

## The labs

| Lab | Topic | What you learn | Files |
|---|---|---|---|
| 1 | [HTTP, Network Tab & CSS Selectors](lab01-http-and-css-selectors/) | Client/server, requests and responses, status codes, the DevTools Network tab, caching; CSS selectors, combinators and pseudo-classes. | Code |
| 2 | [PHP Classes & Objects](lab02-php-classes/) | Turn DatabaseFunctions into a DatabaseTable class, constructors, JokeController and a single entry point (index.php). | Starter + Final |
| 3 | [Adding the Author Controller](lab03-author-controller/) | loadTemplate() and extract(), basic SEO with 301 redirects, AuthorController and a registration form. | Starter + Final |
| 4 | [User Registration](lab04-user-registration/) | Saving the form, validation and error messages, filter_var(), duplicate emails, password_hash(). | Starter + Final |
| 5 | [Cookies, State & Sessions](lab05-cookies-and-sessions/) | Cookies, local storage, PHP sessions, a shopping cart and a basic session login. | Code |
| 6 | [Login System](lab06-login-system/) | password_verify(), an Authentication class, protecting pages, a Login controller and form. | Starter + Final |
| 7 | [Introduction to Web Security](lab07-web-security/) | Hashing, MySQL permissions, SQL injection, XSS, server-side validation. Includes the joke site with an XSS fix. | Code |
| 8 | [Logout & User Tracking](lab08-logout-and-user-tracking/) | Log out, getUser(), saving jokes per author, edit/delete only your own jokes. | Starter + Final |
| 9 | [SASS](lab09-sass/) | Variables, Live Sass Compiler, mixins, extend, nesting, and the joke site's CSS rewritten in Sass. | Code |
| 10 | [CSS Frameworks](lab10-css-frameworks/) | Specificity, icon fonts, CSS resets, minifying, Bootstrap (including the joke site) and Tailwind. | Code |
| 11 | [JavaScript Frameworks](lab11-javascript-frameworks/) | jQuery, AJAX, the Fetch API, JSON, and a first React app with Vite. | Code |
| 12 | [RESTful APIs](lab12-restful-apis/) | A PHP REST API (GET/POST/PUT/DELETE), a secure version, and HTML and React front ends. | Code |

Labs **2, 3, 4, 6, 7 and 8** build **one** project step by step: the **Internet Joke Database** (PHP, MySQL, MVC with classes).
Each of those labs has:

- `starter/` – the finished code from the lab before. Start here.
- `final/` – the finished code for this lab. Use it to check your work, not to copy.

```
Lab 2 → Lab 3 → Lab 4 → Lab 6 → Lab 7 → Lab 8
```

## How to use this repository

### Option 1: Fork it (recommended)

1. Click **Fork** (top right) to make your own copy on your GitHub account.
2. Clone **your fork** to your computer:
   ```bash
   git clone https://github.com/YOUR-USERNAME/COMP1842-Web-Programming-2.git
   ```
3. Work in your fork and push to **your** fork. You cannot push to this repository: only your tutor can change it.

### Option 2: Just download it

Click the green **Code** button → **Download ZIP**.

> **Keeping your coursework private:** a fork of a public repository is public. If you want your own work to be
> private, create a new **private** repository on your account and copy the lab folders into it instead.

## Running the labs

| You need | For |
|---|---|
| [XAMPP](https://www.apachefriends.org/) (Apache + MySQL) | All PHP labs |
| [VS Code](https://code.visualstudio.com/) | Editing. Extensions: **Live Sass Compiler** (Lab 9), **Postcode** (Lab 12) |
| Google Chrome | Testing and DevTools (F12) |
| [Node.js](https://nodejs.org/) | React in Labs 11 and 12 |

1. Copy the lab's `weekN` folder into `C:\xampp\htdocs\COMP1842\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. If the lab has an `.sql` file, import it in phpMyAdmin (`http://localhost/phpmyadmin` → **Import**).
4. Open the lab through the server, e.g. `http://localhost/COMP1842/week2/index.php`
   (never by double-clicking the file).

The database connection uses XAMPP's defaults: user `root`, empty password.
If your MySQL has a password, change it in `includes/DatabaseConnection.php` (or `connect.php` in Lab 12).

## Questions and problems

Found a mistake in the code? Open an **Issue** on this repository and describe it (lab number, file, what happened).

---

For educational use by COMP1842 students. Maintained by [Safa Maqbool](https://github.com/SafaMaqbool).
