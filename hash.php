<?php
echo password_hash("admin123", PASSWORD_DEFAULT);

// -- Admin user (password: "admin123")
// INSERT INTO `users` (`name`, `email`, `password_hash`, `role`) VALUES
// (
//     'Admin',
//     'admin@noteshare.com',
//     'hash-password',
//     'admin'
// );