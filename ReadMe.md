# Student Grade Management System

## How to Run:
1. Place the `student_grades/` folder in your web server root (htdocs for XAMPP, www for WAMP).
2. Start Apache in XAMPP/WAMP.
3. Open `http://localhost/student_grades/` in your browser.
or
1. If you have VS Code, and have PHP installed in your system. Open the folder.
2. Run php -S localhost:3000 or any port you want, I used 3000.
3. Open `http://localhost:3000/` in your browser.

## Default Login:
Username: admin
Password: 1234

## Features:
- Add, View, and Search students.
- Pass/Fail status.
- Summary statistics.
- Bar chart visualization.
- Login/Logout system.

---

# step-by-step walkthrough

### 1) login first (sessions)

“As you can see, I used `session_start()` at the top of my pages to make PHP remember who the user is across page loads.
On `login.php`, when the username/password are correct, I set `$_SESSION['loggedin'] = true;`. That’s the ‘keycard’ the app uses to recognize an authenticated teacher on later pages.

If I didn’t call `session_start()`, PHP would forget the user on every request and `$_SESSION` wouldn’t work — meaning my protected pages couldn’t tell if you’re logged in.”

```php
// login.php
session_start();
if ($_POST) {
  if ($username === 'admin' && $password === '1234') {
    $_SESSION['loggedin'] = true;
    header('Location: index.php'); exit;
  }
}
```

---

### 2) public home vs protected pages

“My `index.php` (Home) is **public** on purpose — anyone can land here and see the app overview.
But `add.php` and `view.php` are **protected**. As you can see, I used a guard at the top of each protected page: if `$_SESSION['loggedin']` is not set, I redirect to `login.php`. That’s how I keep student data private.”

```php
// add.php / view.php
session_start();
if (!isset($_SESSION['loggedin'])) {
  header('Location: login.php'); exit;
}
```

“If I removed that guard, anyone could open `add.php` or `view.php` directly in the browser and add/read grades without logging in.”

---

### 3) add a student (validation + save)

“On `add.php`, I collect **Full Name**, **Student ID**, **Subject**, and **Grade**.
I validate that all fields are present and the grade is between **0 and 100**. If validation passes, I load my `grades.json`, append the new record, and save it back.

I used `json_decode()` and `json_encode(JSON_PRETTY_PRINT)` so the JSON file is easy to read during development.”

```php
// add.php (core)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $id   = trim($_POST['student_id']);
  $subj = $_POST['subject'];
  $grade = (int)$_POST['grade'];

  if ($name && $id && $subj && $grade >= 0 && $grade <= 100) {
    $students = json_decode(@file_get_contents('grades.json'), true) ?: [];
    $students[] = ["name"=>$name,"id"=>$id,"subject"=>$subj,"grade"=>$grade];
    file_put_contents('grades.json', json_encode($students, JSON_PRETTY_PRINT));
    header('Location: view.php?success=1'); exit;
  } else {
    $error = "All fields required. Grade must be 0–100.";
  }
}
```

“If I skipped validation, we could store broken data like empty names or grades above 100, which would break stats and charts.”

---

### 4) view students (filter + table + pass/fail + chart + stats)

“On `view.php`, I load everything from `grades.json`.
I added a **search box** (partial name match using `stripos`) and a **subject filter**. Then I print a table. Status shows **Pass** if grade ≥ 50 (green) and **Fail** otherwise (red). For a quick visual, I render a CSS bar whose width equals the grade percentage.”

```php
// view.php (filtering)
$students = json_decode(@file_get_contents('grades.json'), true) ?: [];
$search = $_GET['search'] ?? '';
$filter = $_GET['subject'] ?? '';

$filtered = array_filter($students, function($s) use ($search,$filter){
  $nameMatch = stripos($s['name'], $search) !== false;   // partial match
  $subjMatch = ($filter === '' || $s['subject'] === $filter);
  return $nameMatch && $subjMatch;
});
```

“Now for the summary numbers, as you can see I used `array_column()` to extract just the grades from the filtered list. That gives me a neat `[80, 72, 93, …]` array without writing a manual loop.”

```php
$grades  = array_column($filtered, 'grade');  // → [..grades..]
```

“Then I used `array_sum()` to add them up and divide by `count($grades)` to get the **Average**. I also used `max()` and `min()` for **Highest** and **Lowest**.”

```php
$average = $grades ? array_sum($grades)/count($grades) : 0;
$highest = $grades ? max($grades) : 0;
$lowest  = $grades ? min($grades) : 0;
```

“If I didn’t use `array_column()`, I’d have to write a loop to pull out grades. If I didn’t use `array_sum()`, I’d also have to manually add each grade. These helpers keep the code short and clear.”

---

### 5) the tiny bar chart (CSS)

“In the table, I show a mini bar chart per student by setting a div’s width to the grade percentage. It’s lightweight and requires no JS.”

```html
<td>
  <div class="bar" style="width: <?= $s['grade'] ?>%"><?= $s['grade'] ?>%</div>
</td>
```

```css
.bar { height:20px; color:#fff; text-align:center; font-size:12px; background:green; display: flex; justify-content: center; align-items: center;
```

---

### 6) dynamic navbar (logged in vs logged out)

“My nav shows different links depending on whether you’re logged in. I just check `isset($_SESSION['loggedin'])` and toggle the menu items. This makes the UI feel consistent and prevents users from clicking into protected pages.”

---

### 7) logout (clean exit)

“When you click **Logout**, I call `session_destroy()` to invalidate the session, then send you back to Home. This removes your ‘keycard’ so protected pages lock again.”

```php
// logout.php
session_start();
session_destroy();
header('Location: index.php'); exit;
```

---

## quick glossary (why these functions)

* **`session_start()`** – opens/resumes the session so I can use `$_SESSION` to remember login state.
* **`$_SESSION['loggedin']`** – boolean flag that says “this user is authenticated”.
* **`header('Location: …'); exit;`** – safely redirects and stops further output.
* **`json_decode()/json_encode()`** – load/save our `grades.json` datastore.
* **`array_filter()`** – filter students based on search/subject.
* **`stripos()`** – case-insensitive partial match for the name search.
* **`array_column()`** – pull just the `grade` values from student rows.
* **`array_sum()` + `count()`** – compute the average.
* **`max()/min()`** – highest/lowest grade.
* **CSS `.bar`** – quick bar chart visualization (no JS).

---

## why home is open and the rest are locked

* **Home (`index.php`)** is a public landing page that explains the app and shows navigation.
* **Add** and **View** deal with **actual student data**, so they’re **behind login**.

---

## try-it and see

1. **Open `add.php` while logged out** → you’ll be redirected to `login.php`.
2. **Log in**, then **Add a Student** → you’ll see a success redirect to `view.php`.
3. **Search** for part of a student’s name and **filter** by subject → table updates live on submit.
4. Check **Pass/Fail** colors and the **bar widths**; they match the grade values.
5. Look at **Average/Highest/Lowest**; add another student and see the numbers update.
6. **Logout** → try `view.php` again; you’ll be forced to log in.

---
