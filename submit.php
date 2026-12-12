<?php
// ---------------------------------------------------------------
// submit.php — receives the registration form, validates it again
// on the server (never trust client-side checks alone), and shows
// the submitted details in a styled table.
// ---------------------------------------------------------------

// Redirect if someone opens this page directly
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Clean input: trim spaces and escape HTML to prevent XSS
function clean($key) {
    return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key]), ENT_QUOTES, "UTF-8") : "";
}

$fullname = clean("fullname");
$dob      = clean("dob");
$gender   = clean("gender");
$usn      = strtoupper(clean("usn"));
$email    = clean("email");
$phone    = clean("phone");
$address  = clean("address");
$state    = clean("state");
$city     = clean("city");
$branch   = clean("branch");
$semester = clean("semester");
$password = isset($_POST["password"]) ? $_POST["password"] : "";
$cpass    = isset($_POST["cpassword"]) ? $_POST["cpassword"] : "";
$terms    = isset($_POST["terms"]);
$skills   = isset($_POST["skills"]) && is_array($_POST["skills"])
            ? array_map(function ($s) { return htmlspecialchars($s, ENT_QUOTES, "UTF-8"); }, $_POST["skills"])
            : [];

// ---------- Server-side validation ----------
$errors = [];
if (!preg_match("/^[A-Za-z][A-Za-z .]{2,49}$/", $fullname)) $errors[] = "Invalid full name.";
if (empty($dob))                                             $errors[] = "Date of birth is required.";
if (!in_array($gender, ["Male", "Female", "Other"]))         $errors[] = "Gender is required.";
if (!preg_match("/^[1-4][A-Z]{2}\d{2}[A-Z]{2}\d{3}$/", $usn)) $errors[] = "Invalid USN.";
if (!filter_var(html_entity_decode($email), FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
if (!preg_match("/^[6-9]\d{9}$/", $phone))                   $errors[] = "Invalid mobile number.";
if (strlen($address) < 10)                                   $errors[] = "Address is too short.";
if (empty($state))                                           $errors[] = "State is required.";
if (empty($city))                                            $errors[] = "City is required.";
if (empty($branch))                                          $errors[] = "Branch is required.";
if (empty($semester))                                        $errors[] = "Semester is required.";
if (count($skills) === 0)                                    $errors[] = "Select at least one skill.";
if (!preg_match("/^(?=.*\d).{8,}$/", $password))             $errors[] = "Password must be 8+ characters with a number.";
if ($password !== $cpass)                                    $errors[] = "Passwords do not match.";
if (!$terms)                                                 $errors[] = "Declaration must be accepted.";

// Derived values
$age = "";
if ($dob) {
    $age = (new DateTime($dob))->diff(new DateTime())->y;
    $dobFormatted = date("d-m-Y", strtotime($dob));
}
$regId = "REG" . date("Ymd") . rand(1000, 9999);
$submittedAt = date("d M Y, h:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo empty($errors) ? "Registration Successful" : "Registration Failed"; ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="wrapper">

  <?php if (!empty($errors)): ?>
    <div class="result-head fail">
      <div class="tick">&#10006;</div>
      <h1>Registration Failed</h1>
      <p>Please correct the following and try again:</p>
    </div>
    <div class="result-body">
      <ul class="err-list">
        <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
      </ul>
      <div class="result-actions">
        <a href="javascript:history.back()" class="btn">&larr; Go Back</a>
      </div>
    </div>

  <?php else: ?>
    <div class="result-head">
      <div class="tick">&#10004;</div>
      <h1>Registration Successful!</h1>
      <p>Welcome, <?php echo $fullname; ?>. Your details are shown below.</p>
    </div>

    <div class="result-body">
      <p class="reg-id">Registration ID: <strong><?php echo $regId; ?></strong> &nbsp;|&nbsp; Submitted on <?php echo $submittedAt; ?></p>

      <span class="section-label">Personal Details</span>
      <table class="details">
        <tr><th>Full Name</th><td><?php echo $fullname; ?></td></tr>
        <tr><th>Date of Birth</th><td><?php echo $dobFormatted; ?> (Age: <?php echo $age; ?>)</td></tr>
        <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
        <tr><th>USN</th><td><?php echo $usn; ?></td></tr>
      </table>

      <span class="section-label">Contact Details</span>
      <table class="details">
        <tr><th>Email</th><td><?php echo $email; ?></td></tr>
        <tr><th>Mobile</th><td>+91 <?php echo $phone; ?></td></tr>
        <tr><th>Address</th><td><?php echo nl2br($address); ?></td></tr>
        <tr><th>City / State</th><td><?php echo "$city, $state"; ?></td></tr>
      </table>

      <span class="section-label">Academic Details</span>
      <table class="details">
        <tr><th>Branch</th><td><?php echo $branch; ?></td></tr>
        <tr><th>Semester</th><td><?php echo $semester; ?></td></tr>
        <tr><th>Skills</th><td>
          <?php foreach ($skills as $s) echo "<span class='badge'>$s</span>"; ?>
        </td></tr>
        <tr><th>Password</th><td><?php echo str_repeat("&#9679;", strlen($password)); ?> (hidden)</td></tr>
      </table>

      <div class="result-actions">
        <button class="btn btn-light" onclick="window.print()">&#128424; Print</button>
        <a href="index.html" class="btn">Register Another</a>
      </div>
    </div>
  <?php endif; ?>

  </div>
</body>
</html>
