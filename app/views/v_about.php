<head></head>
<body>
    <h1>Users hii</h1>
<?php if (!empty($data['users'])): ?>
    <?php foreach($data['users'] as $user): ?>
        <p><?php echo $user->email; ?></p>
    <?php endforeach; ?>
<?php else: ?>
    <p>No users found.</p>
<?php endif; ?>
</body>
