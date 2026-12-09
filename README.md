# CodeIgniter 3 Learning

Notes and practice exercises following the official CodeIgniter 3 User Guide.

---

## Questions & Answers (Revision Notes)

### 1. What is `APPPATH`?
`APPPATH` is a built-in CodeIgniter constant that holds the full path to the `application/` folder (e.g., `C:\xampp\htdocs\ci3-learning\application\`).
Using `APPPATH . 'views/pages/' . $page . '.php'` gives `file_exists()` the full disk path to check if the view file exists.

### 2. Why doesn't `$this->load->view('templates/header')` include `views/` or `.php`?
`$this->load->view(...)` always starts inside `application/views/` and automatically appends `.php`:
- `'templates/header'` loads `application/views/templates/header.php`
- `'pages/' . $page` loads `application/views/pages/home.php`

### 3. Why does `header.php` use `$title` instead of `$data['title']`?
When `$data` is passed as the second argument to `$this->load->view('templates/header', $data)`, CodeIgniter runs PHP's `extract($data)` behind the scenes.
`extract($data)` turns every array key in `$data` into its own variable inside the view (so `$data['title']` becomes `$title`).

### 4. Why `'pages/view'` uses lowercase `p` when the file is `Pages.php`
In CI3 routes and URLs, controller names are written in lowercase (`'pages/view'`). CodeIgniter automatically capitalizes the first letter (`Pages`) when loading `application/controllers/Pages.php`.

### 5. Why `'pages/view'` has no `()` parentheses
`'pages/view'` is a **route string** (a URL-to-controller mapping), not a PHP function call. CodeIgniter splits it at `/`, loads `Pages`, and calls `view()` for you automatically.

### 6. What is `$1` in `$route['(:any)'] = 'pages/view/$1';`?
`(:any)` is a capture group `(...)` that catches whatever word is in the URL, and `$1` pastes that captured value into the target route:
- URL `.../index.php/about` -> `(:any)` catches `about` -> `$1` becomes `about` -> CI3 calls `Pages::view('about')`.

### 7. What is a `slug`?
A `slug` is a clean, URL-friendly version of a title (lowercase, spaces replaced with `-`).
For example, `"First News"` becomes `"first-news"`, so the URL looks like `/news/first-news` instead of `/news?id=1`.

### 8. CodeIgniter 3 Query Builder vs. Raw SQL
- `$this->db->get('notes')` -> `SELECT * FROM notes;`
  - `->result_array()` returns all rows as an array of associative arrays (like `while ($row = $result->fetch_assoc())`).
- `$this->db->get_where('notes', array('slug' => $slug))` -> `SELECT * FROM notes WHERE slug = ?;` (escaped automatically).
  - `->row_array()` returns 1 single row as an associative array.

### 9. Why `$this->load->view(...)` is not placed in `__construct()`
`__construct()` runs before `index()` or `view()`, so `$data` (`$title`, `$notes`) does not exist yet. Also, different methods load different views (`notes/index` vs `notes/view`, or no view at all for redirects/AJAX).

### 10. What does `'notes/index'` mean?
It refers to the file `application/views/notes/index.php` (inside the `notes` subfolder of `views/`).

### 11. Why can't we write `'templates/*'`?
`templates/header` (top `<html>...<body>`) must load **before** the page content (`notes/index`), and `templates/footer` (closing `</body></html>`) must load **after** it. Loading them one by one keeps the HTML in the right order.

### 12. Why is there no `php-basics.php` file for `/notes/php-basics`?
In CodeIgniter (MVC), `php-basics` is **data** (a `$slug` parameter), not a `.php` file:
1. `routes.php` catches `php-basics` with `$route['notes/(:any)'] = 'notes/view/$1';`.
2. It calls `Notes::view('php-basics')`.
3. `Notes_model` fetches the row where `slug = 'php-basics'` from MySQL.
4. The **same** `views/notes/view.php` file displays it. One `view.php` file can render thousands of different notes.

### 13. How `routes.php` Works & Full Call Sequence
- **Golden Rule:** `routes.php` **never** points to a View (`views/...`). The right side of `=` is always **`controller/method`**.
  - `$route['notes'] = 'notes';` -> URL `/notes` calls `Notes::index()` (default method is `index`).
  - `$route['notes/(:any)'] = 'notes/view/$1';` -> URL `/notes/php-basics` calls `Notes::view('php-basics')`.
- **Call Sequence for `/notes/php-basics`:**
  1. `index.php` receives the request and checks `routes.php` top-to-bottom.
  2. `notes/(:any)` matches; `$1` = `'php-basics'` -> loads `Notes.php` (`Notes::__construct()` runs first).
  3. `Notes::view('php-basics')` calls `Notes_model::get_notes('php-basics')`.
  4. `Notes_model` queries MySQL (`SELECT * FROM notes WHERE slug = 'php-basics'`) and returns the row.
  5. `Notes::view()` loads `templates/header`, `notes/view`, and `templates/footer` and sends HTML to the browser.
