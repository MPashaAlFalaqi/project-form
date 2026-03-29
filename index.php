<?php
require_once 'Person.php';

$person = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $person = new Person(
        htmlspecialchars($_POST['firstname']),
        htmlspecialchars($_POST['lastname']),
        htmlspecialchars($_POST['phone']),
        htmlspecialchars($_POST['email']),
        htmlspecialchars($_POST['address'])
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 60px auto; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 10px;
                          border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #1a6bb5; color: white; padding: 8px 20px;
                 border: none; border-radius: 4px; cursor: pointer; }
        .result { margin-top: 20px; font-size: 14px; }
        a { font-size: 13px; color: gray; }
    </style>
</head>
<body>

<form method="POST">
    <input type="text" name="firstname" placeholder="Firstname" value="<?= $person?->firstname ?? '' ?>">
    <input type="text" name="lastname"  placeholder="Lastname" value="<?= $person?->lastname ?? '' ?>">
    <input type="text" name="phone" placeholder="Phone Number" value="<?= $person?->phone ?? '' ?>">

    <input type="email" name="email" placeholder="Email">
    <textarea name="address" placeholder="Address" rows="4"><?= $person?->address ?? '' ?></textarea>
    <button type="submit">Submit</button>
</form>

<?php if ($person): ?>
<div class="result">
    <p>Hi, my name is <?= $person->getFullName() ?></p>
    <p>Phone Number : <?= $person->phone ?></p>
    <p>Email : <?= $person->email ?></p>
    <p>Address : <?= $person->address ?></p>
    <a href="index.php">Reset</a>
</div>
<?php endif; ?>

</body>
</html>