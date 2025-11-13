<?php
$plain = 'my-secret-api-key-123';
echo password_hash($plain, PASSWORD_DEFAULT);
