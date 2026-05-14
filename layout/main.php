<div class="p-3">

<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch($page){

    case 'about':
        include 'pages/about.php';
        break;

    case 'contact':
        include 'pages/contact.php';
        break;

    case 'level':
        include 'pages/level.php';
        break;

    case 'studies':
        include 'pages/studies.php';
        break;

    case 'studies_form':
        include 'pages/studies_form.php';
        break;

    case 'studies_detail':
        include 'pages/studies_detail.php';
        break;

    case 'login':
        include 'pages/login.php';
        break;

    default:
        include 'pages/home.php';
        break;

    case 'list':
        include 'pages/studies_list.php';
        break;
        
}

?>

</div>