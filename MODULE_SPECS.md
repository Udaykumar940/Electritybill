# Module Specifications

## `includes/header.php`
- Module name: Header
- Input: session state, request
- Preconditions: PHP session available, `includes/db.php` exists
- Logic (pseudo):
  1. Ensure session started
  2. Include DB and helper modules
  3. Verify `$_SESSION['consumer_service']` exists, otherwise redirect to login
  4. Output page header and navigation HTML
- Output: HTML header and open `.page` container

## `includes/footer.php`
- Module name: Footer
- Input: none
- Preconditions: header opened `.page` container
- Logic: close `.page`, `</body>`, `</html>`
- Output: closing HTML

## `includes/functions.php`
- Module name: Helpers
- Functions:
  - `getConsumerByService($conn, $service)`
    - Input: mysqli connection, service id
    - Preconditions: DB connection open
    - Logic: prepared statement to fetch consumer row
    - Output: associative array or null

  - `getBillsByService($conn, $service)`
    - Input: mysqli connection, service id
    - Preconditions: DB connection open
    - Logic: prepared statement to fetch bills ordered by id desc
    - Output: mysqli_result or false

For each function, use prepared statements and return clear error/empty results for callers to handle.
