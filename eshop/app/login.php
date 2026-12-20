<?php
Eshop::logIn(new User(Cleaner::str('login', 40), Cleaner::password()));
redirect('/admin');
