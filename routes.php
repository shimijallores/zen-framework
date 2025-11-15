<?php

// Example Routings

// CRUD (airlines in this case)
$router->get('/airlines', 'airlines/index.php')->only('admin');
$router->delete('/airlines', 'airlines/destroy.php')->only('admin');
$router->patch('/airlines', 'airlines/update.php')->only('admin');
$router->post('/airlines', 'airlines/store.php')->only('admin');

//Login
$router->get('/login', 'authentication/login.php')->only('guest');
$router->post('/login', 'authentication/signin.php')->only('guest');

//Register
$router->get('/register', 'authentication/register.php')->only('guest');
$router->post('/register', 'authentication/signup.php')->only('guest');

//Logout
$router->delete('/logout', 'authentication/logout.php')->only('admin');
