<?php
// index.php — Form + processing
// Put this file in C:\xampp\htdocs\form_app\index.php (or your htdocs path)

session_start();

// CONFIG
$storageDir = __DIR__ . '/data';
$csvFile = $storageDir . '/submissions.csv';
$maxMessageLength = 1000; // example limit

// Ensure data directory exists
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true); // readable by webserver
}

// Helpers
function sanitize_text($s) {
    $s = trim($s);
    // remove tags, but preserve line breaks for message
    $s = strip_tags($s);
    // replace CR/LF to avoid injection in headers or file metadata
    $s = str_replace(["\r","\n"], [' ', ' '], $s);
    return $s;
}

$errors = [];
$success = false;
$old = ['name' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- 1) Collect & sanitize inputs ---
    $old['name'] = $_POST['name'] ?? '';
    $old['email'] = $_POST['email'] ?? '';
    $old['message'] = $_POST['message'] ?? '';

    $name = sanitize_text($old['name']);
    $email = filter_var(trim($old['email']), FILTER_SANITIZE_EMAIL);
    // Allow multiline message but strip tags; preserve newlines in CSV by storing as-is
    $message_raw = trim($_POST['message'] ?? '');
    $message = strip_tags($message_raw); // remove HTML

    // Block newline injection in email/name
    $name = str_replace(["\r","\n"], ' ', $name);
    $email = str_replace(["\r","\n"], '', $email);

    // --- 2) Validate ---
    if ($name === '') $errors[] = "Name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if (strlen($message) > $maxMessageLength) $errors[] = "Message must be at most {$maxMessageLength} characters.";

    // Optionally: more validation (e.g. regex for name, numeric fields, date format)

    // --- 3) If valid, write to CSV ---
    if (empty($errors)) {
        $now = date('Y-m-d H:i:s');
        // Use fopen + flock + fputcsv for safe concurrent writes and correct CSV escaping
        $fp = @fopen($csvFile, 'a');
        if (!$fp) {
            $errors[] = "Server error: cannot open data file for writing.";
            error_log("Cannot open $csvFile for writing. Check permissions.");
        } else {
            // Acquire exclusive lock
            if (flock($fp, LOCK_EX)) {
                // If file is newly created or empty, write header row
                clearstatcache(true, $csvFile);
                if (filesize($csvFile) === 0) {
                    fputcsv($fp, ['submitted_at','name','email','message']);
                }
                // Save as CSV row; fputcsv will handle commas and quotes inside message
                fputcsv($fp, [$now, $name, $email, $message]);
                fflush($fp);
                flock($fp, LOCK_UN);
                fclose($fp);

                $success = true;
                // Prevent form resubmission if user refreshes: redirect (Post/Redirect/Get)
                header('Location: ' . $_SERVER['REQUEST_URI'] . '?saved=1');
                exit;
            } else {
                $errors[] = "Server busy: cannot lock the data file. Please try again.";
                fclose($fp);
            }
        }
    }
}

// If redirected after save, show success message
if (isset($_GET['saved']) && $_GET['saved'] == '1') {
    $success = true;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Submit form — Save to CSV</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    .error { color: darkred; }
    .success { color: green; }
    label { display:block; margin-top:10px; }
    textarea { width: 100%; height: 120px; }
    input[type="text"], input[type="email"] { width: 100%; padding:6px; }
  </style>
</head>
<body>
  <h1>Submit feedback</h1>

  <?php if ($success): ?>
    <p class="success">✅ Thank you — your form was saved successfully.</p>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="error"><strong>Please fix these issues:</strong>
      <ul><?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" action="">
    <label>Name (required)
      <input type="text" name="name" value="<?=htmlspecialchars($old['name'])?>" maxlength="100" required>
    </label>

    <label>Email (required)
      <input type="email" name="email" value="<?=htmlspecialchars($old['email'])?>" maxlength="255" required>
    </label>

    <label>Message
      <textarea name="message" maxlength="1000"><?=htmlspecialchars($old['message'])?></textarea>
    </label>

    <button type="submit">Submit</button>
  </form>

  <hr>
  <h2>View saved rows (CSV)</h2>
  <?php
    // Show last 10 rows (optional)
    if (file_exists($csvFile)) {
        echo "<p>Latest rows:</p>";
        echo "<table border='1' cellpadding='6'><thead><tr><th>submitted_at</th><th>name</th><th>email</th><th>message</th></tr></thead><tbody>";
        $r = fopen($csvFile, 'r');
        // Read all rows and print last 10 (skip header)
        $rows = [];
        while (($row = fgetcsv($r)) !== false) {
            $rows[] = $row;
        }
        fclose($r);
        // remove header
        if (count($rows) > 0) array_shift($rows);
        $showRows = array_slice($rows, -10);
        foreach ($showRows as $row) {
            echo "<tr>";
            foreach ($row as $cell) {
                echo "<td>" . nl2br(htmlspecialchars($cell)) . "</td>";
            }
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p>No data file yet.</p>";
    }
  ?>
</body>
</html>
