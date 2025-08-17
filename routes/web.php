<?php

use App\Controllers\BookController;
use App\Core\Router;


$router=new Router();

$router->get('/Books-System/public/Books',[BookController::class,'index']);
