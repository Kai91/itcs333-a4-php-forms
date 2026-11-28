<?php
declare(strict_types=1);



require_once __DIR__ . '/../src/validate.php';

  $name = '';
  $email = '';
  $message = '';
  $errors = [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $name = trim($_POST['name'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $message = trim($_POST['message'] ?? '');

      if (!validate_required($name)) {
          $errors['name'] = 'Name is required.';
      } elseif (!validate_length($name, 2, 60)) {
          $errors['name'] = 'Name must be between 2 and 60 characters.';
      }

      if (!validate_required($email)) {
          $errors['email'] = 'Email is required.';
      } elseif (!validate_email($email)) {
          $errors['email'] = 'Email must be a valid email address.';
      }

      if (!validate_required($message)) {
          $errors['message'] = 'Message is required.';
      } elseif (!validate_length($message, 10, 1000)) {
          $errors['message'] = 'Message must be between 10 and 1000 characters.';
      }

      if (empty($errors)) {
          header('Location: success.php');
          exit;
      }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <?php if (isset($_GET['sent']) && $_GET['sent'] === '1'): ?>
    <p>Sent successfully</p>
  <?php endif; ?>

  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"></label><br>
    <?php if (isset($errors['name'])): ?>
      <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
    <?php endif; ?>

    <label>Email <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"></label><br>
    <?php if (isset($errors['email'])): ?>
      <p class="error"><?= htmlspecialchars($errors['email']) ?></p>
    <?php endif; ?>

    <label>Message <textarea name="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea></label><br>
    <?php if (isset($errors['message'])): ?>
      <p class="error"><?= htmlspecialchars($errors['message']) ?></p>
    <?php endif; ?>

    <button type="submit">Send</button>
  </form>
</body>
</html>
