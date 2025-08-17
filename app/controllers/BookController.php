<?php

namespace App\Controllers;

use App\Models\Book;

class BookController{

    function index(){
        $book=new Book();

        $books=$book->all();

       require __DIR__ . '/../views/Books/index.php';

    }

    // function show(){

    // }

    // function create(){

    //     require __DIR__.'./../views/posts/create.php';
    // }

    // function store(){
    //     $post =new Post();
        
    //     $post->create($_POST['title'],$_POST['body']);

    //     $this->index();
    // }
}