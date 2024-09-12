
<h1>Users hi</h1>
<?php foreach($data['users'] as $user): ?>
    <p><?php echo $user->email; ?></p>
<?php endforeach; ?>
