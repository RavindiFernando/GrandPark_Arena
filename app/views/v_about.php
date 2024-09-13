<html>
    <head>
        <title><?php echo SITENAME;?></title>
    </head>
    <body>
        
        <h1>Users</h1>
        <?php foreach($data['users'] as $user): ?>
            <p><?php echo $user->email; ?></p>
        <?php endforeach; ?>

    </body>
</html> 