#  Contact Form with Spam Protection

### 🛡 WCT Task 1 – Laravel 10 Project

---

##  Project Overview

This project is a **Contact Form System** developed using **Laravel 10** and **Tailwind CSS**.

The system allows users to:

* Submit a subject
* Submit an email address
* Submit an optional phone number
* Submit a message

In addition, the system implements **server-side spam protection** to prevent automated bot submissions.

This project demonstrates both **form handling** and **basic web security mechanisms** in Laravel.

---

## 🛠 Technology Stack

| Technology    | Purpose              |
| ------------- | -------------------- |
| Laravel 10    | Backend Framework    |
| PHP 8.2       | Server-side Language |
| MySQL (XAMPP) | Database             |
| Tailwind CSS  | UI Styling           |
| Vite          | Asset Bundling       |

---

##  Database Setup

### 1️⃣ Create Database

Open **phpMyAdmin** and create a new database:

```
contact_db
```

---

### 2️⃣ Configure `.env`

Open the `.env` file and update database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=contact_db
DB_USERNAME=root
DB_PASSWORD=
```

---

### 3️⃣ Run Migration

Run the following command:

```bash
php artisan migrate
```

This will create the `contacts` table automatically.

---

##  How to Run the Project

Open **two terminals** inside the project folder.

### Terminal 1 – Start Laravel Server

```bash
php artisan serve
```

---

### Terminal 2 – Start Vite & Tailwind

```bash
npm install
npm run dev
```

---

Open the browser:

```
http://127.0.0.1:8000
```

---

#  Spam Protection Implemented

## ✅ 1️⃣ Honeypot Spam Filter

A hidden input field is added to trap bots.

### Blade (Hidden Field)

```html
<input type="text" name="website" class="hidden">
```

### Controller Validation

```php
if ($request->website != null) {
    return back()->withErrors(['Spam detected! 👻']);
}
```

### 🔎 How It Works

* The hidden field is invisible to real users.
* Bots automatically fill all input fields.
* If the hidden field contains data, the system detects it as spam.
* The request is rejected and not stored in the database.

---

##  Additional Security Features

✔ Server-side validation
✔ CSRF protection (`@csrf`)
✔ Laravel validation rules
✔ Optional spam logging (advanced)

---

#  How to Test Spam Protection

## 🔹 Test 1: Normal User Submission

1. Fill Subject, Email, and Message.
2. Leave hidden field empty.
3. Click **Send Message**.

### ✅ Expected Result:

* Data saved in database.
* Success message displayed.
* Record appears in `contacts` table.

---

## 🔹 Test 2: Simulate Bot Using Browser Inspect

1. Right-click → **Inspect**
2. Locate hidden field:

```html
<input type="text" name="website" class="hidden">
```

3. Remove `class="hidden"`
4. Enter any value (e.g., `spam`)
5. Submit form.

### ❌ Expected Result:

* "Spam detected!" message appears.
* No record inserted into database.
* Submission blocked.

---

## 🔹 Test 3: Simulate Bot Using Script (Advanced)

Example Node.js spam bot:

```javascript
import axios from "axios";

axios.post('http://127.0.0.1:8000', {
    subject: "Spam Attack",
    email: "bot@spam.com",
    phone: "123",
    message: "Spam Message",
    website: "spam-filled"
})
.then(res => {
    console.log("Bot request sent");
})
.catch(err => {
    console.log("Blocked by server");
});
```

### ❌ Expected Result:

* Request blocked by server.
* No database insertion.
* Optional spam log recorded.

---

# 📊 System Workflow

```
User / Bot
     ↓
Form Submission
     ↓
Controller Validation
     ↓
Spam Check (Honeypot)
     ↓
If Clean → Save to Database
If Spam → Reject Request
```

---

#  Security Concepts Demonstrated

* Backend Validation
* Honeypot Technique
* CSRF Protection
* Input Sanitization
* Basic Bot Simulation Testing

---

#  Conclusion

This project demonstrates how to build a secure contact form in Laravel 10 with:

* Clean UI using Tailwind CSS
* Proper server-side validation
* Basic spam protection mechanisms
* Real-world testing using bot simulation

The implementation ensures that automated bot submissions are blocked while legitimate users can submit messages successfully.

---

# About author

**Rathanak Phan**  
Information Technology Engineering  
Royal University of Phnom Penh  
WCT – Web & Cloud Technology  

---

