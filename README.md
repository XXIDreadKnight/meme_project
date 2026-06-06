
### SECTION 1: BACK-END

**1. Registration-Authorization (tied to email)**
*   **Where in code:** `classes/User.php` (lines 10–30) and `register.php`.
*   **Explanation:** "I created a `User` class that handles registration. It checks if the email is already in the database using a prepared statement. In `register.php`, the HTML form uses `type='email'` for basic validation before it even hits the server."

**2. Upload file & Database entry**
*   **Where in code:** `classes/Meme.php` in the `upload()` method.
*   **Explanation:** "The `upload()` function handles two things: it moves the physical file to `assets/uploads/` using `move_uploaded_file()`, and then it inserts the file path and user ID into the `memes` table."

**3. CRUD based on status (Admin, Moderator, User)**
*   **Where in code:** `admin.php` (for Admin/Mod) and `index.php` (for users to 'Select' or View).
*   **Explanation:** 
    *   **Admin:** Can Delete and Update (Toggle Status).
    *   **Moderator:** Can only Update (Toggle Status).
    *   **User:** Can Select (View) and Create (Upload).
    *   "I used `if($_SESSION['role'] == 'admin')` checks to hide or show buttons based on these permissions."

**4. Database Design (4 Tables, 1:N, N:N)**
*   **Where in code:** The SQL schema I ran in phpMyAdmin.
*   **The Relationships:**
    *   **1:N:** One **User** has many **Memes** (Linked via `user_id` in the `memes` table).
    *   **N:N (Tags):** One **Meme** has many **Tags**, and one Tag belongs to many Memes (Linked via the `meme_tags` pivot table).
    *   **N:N (Likes):** One **User** can like many **Memes** (Linked via the `likes` pivot table).

**5. Admin File I/O (Write/View user info in file)**
*   **Where in code:** `admin.php` (Look for `file_put_contents` and `file_get_contents`).
*   **Explanation:** "I used the `logs/` directory to store a `.txt` file. The admin can write a note about a user, and it appends that text to the file. I then use `nl2br()` to display that file content back on the admin dashboard."

**6. OOP, Sessions, and Cookies**
*   **Where in code:** All files in `classes/` (OOP) and `includes/header.php` (`session_start()`).
*   **Explanation:** "I used **OOP** to encapsulate my logic (Database, User, and Meme classes). I used **Sessions** to track logged-in users and their roles securely across pages. I also configured the session cookies to be `HttpOnly` for security."

---

### SECTION 2: SECURITY & CONSIDERATIONS

**1. Input Validation & SQL Injection**
*   **Answer:** "I never trust user input. I used **PDO Prepared Statements** with placeholders (`?`) for every query. This prevents SQL Injection because the data is sent to the server separately from the command."

**2. Password Hashing**
*   **Where in code:** `classes/User.php` (Inside `register` and `login`).
*   **Explanation:** "I used `password_hash()` with the BCRYPT algorithm for storage and `password_verify()` for login. We never store plain-text passwords."

**3. File Security (Types and Names)**
*   **Where in code:** `classes/Meme.php` in the `upload()` method.
*   **Explanation:** "I restricted files to `jpg, png, gif` and checked the size (limit 5MB). I also sanitized the filename using `uniqid()` so a user cannot upload a file named `hack.php` or overwrite existing files."

---

### SECTION 3: FRONT-END

**1. 5 Pages & Layout**
*   **The Pages:** `index.php`, `login.php`, `register.php`, `upload.php`, `admin.php`.
*   **Explanation:** "The layout is built using **CSS Grid** and **Flexbox**—no tables were used for layout. It is fully responsive."

**2. CSS3 Styling (Gradients, Shadows, Colors)**
*   **Where in code:** `assets/css/style.css`.
*   **Specifics:** 
    *   **Gradients:** On the `.btn-main`.
    *   **Shadows:** On the `.meme-card`.
    *   **Color Harmony:** I used `:root` variables with `HEX`, `RGBA`, and `HSL`. I used the HSL format specifically for the dynamic 'glow' colors to ensure harmony.

**3. CSS3 Animations (Transition, Transform, Animation)**
*   **Where in code:** `assets/css/style.css`.
*   **The Animation:** The `@keyframes fadeIn` and the `@keyframes glow`.
*   **The Transform/Transition:** The `.meme-card:hover` effect that scales the card and changes the shadow.

**4. jQuery Interactivity**
*   **Where in code:** `assets/js/script.js`.
*   **Explanation:** "I used jQuery to add an interactive feel. For example, when you click the 'Like' button, there is a visual scale effect, and the gallery uses a jQuery `fadeIn()` when the page loads."
