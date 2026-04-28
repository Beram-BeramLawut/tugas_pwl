<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title?></title>
</head>
<body>
        <h1>Login</h1>
        <?php echo form_open('login/auth'); ?>
        <label for="email">Email</label>
        <input type="text" id="email" name="password" required><br><br>

        <label for="password">Password></label>
        <input type="password" id="password" name="password" required><><br><br>

        <button type="sumbit">login</button>
        <?php echo form_close(); ?>
    </body>
</html>