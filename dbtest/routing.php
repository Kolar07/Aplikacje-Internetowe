<?php
use core\App;
use core\Utils;

App::getRouter()->setDefaultRoute('calcShow'); 
App::getRouter()->setLoginRoute('login');      

// Dostępne dla zalogowanych
Utils::addRoute('calcShow', 'CalcCtrl', ['user', 'admin']);
Utils::addRoute('calcCompute', 'CalcCtrl', ['user', 'admin']);

// Logowanie i wylogowanie 
Utils::addRoute('login', 'LoginCtrl');
Utils::addRoute('logout', 'LoginCtrl');