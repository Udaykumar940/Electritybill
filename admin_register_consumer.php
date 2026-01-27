<?php
session_start();

include "includes/db.php";
<?php
include __DIR__ . '/includes/header.php';

requireRole('admin');

$error = '';
$success = '';

function registerConsumer($conn, $data){
    $service = generateService($conn);

    $stmt = $conn->prepare(
        "INSERT INTO consumers (service_no,type,name,address,phone,email,pincode,current_reading) VALUES (?,?,?,?,?,?,?,0)"
    );
    $stmt->bind_param(
        "sssssss",
        $service,
        $data['type'],
        $data['name'],
        $data['address'],
        $data['phone'],
        $data['email'],
        $data['pincode']
    );
    $stmt->execute();
    $stmt->close();
    return $service;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $type = $_POST['type'] ?? '';

    if (!validName($name)) {
        $error = 'Name must start with capital letter and contain only alphabets (max 20)';
    } elseif (!validPhone($phone)) {
        $error = 'Phone number must contain exactly 10 digits';
    } elseif (!in_array($type, ['domestic','commercial','industrial'])){
        $error = 'Invalid consumer type';
    } else {
        $service = registerConsumer($conn, $_POST);
        $success = 'Consumer Registered Successfully. Service Number: ' . htmlspecialchars($service);
    }
}
?>

<div class="container">
<h2>Register Consumer</h2>

<?php
if ($error) echo "<div class='card'>" . htmlspecialchars($error) . "</div>";
if ($success) echo "<div class='card'>" . $success . "</div>";
?>

<form method="post" onsubmit="return validateForm();">

<label>Name</label>
<input id="name" name="name" onblur="validateName()" required>
<div id="nameErr" class="error-text"></div>

<label>Type</label>
<select name="type">
<option value="domestic">Domestic</option>
<option value="commercial">Commercial</option>
<option value="industrial">Industrial</option>
</select>

<label>Phone</label>
<input id="phone" name="phone" onblur="validatePhone()" required>
<div id="phoneErr" class="error-text"></div>

<label>Email</label>
<input type="email" name="email">

<label>Pincode</label>
<input name="pincode">

<label>Address</label>
<textarea name="address"></textarea>

<button type="submit">Register</button>

</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
