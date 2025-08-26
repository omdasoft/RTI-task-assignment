<?php 
namespace App\Controllers;

class SiteController 
{
    public function index()
    {
        $file = VIEW_PATH.'/index.html';

        if (file_exists($file)) {
            header("Content-Type: text/html");
            readfile($file);
            exit;
        } else {
            http_response_code(404);
            echo "View not found!";
        }
    }
}
