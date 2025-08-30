<?php

$standalone_page = ["accueil","forgotpassword","verification","verificationpassword","resetpassword","404"];
$request_uri=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$routes=require __DIR__ .'/routes/web.php';
$request_uri=rtrim($request_uri,"/")?:"/";
$route=$routes[$request_uri]??'404';
if($route=='404'){
    http_response_code(404);
    $page="404";

}elseif(is_array($route)){
    $controllerName=$route[0];
    $method=$route[1];
    spl_autoload_register(function($class){
        $file="app/controller/$class.php";
        if(file_exists($file)){
            require $file;
        }
    }
   );
   $controller=new $controllerName();
   $page=$controller->$method();
   if(property_exists($controller,'viewData')&& !empty($controller->viewData)){

    extract($controller->viewData);

   }else{
    // $page=$route;
    
   };
}
?>

<!DOCTYPE html>
<html lang="fr">

 <?php include "view/components/head.php"; ?>

  <body class="bg-slate-100 text-gray-800">

  <?php if (in_array($page, $standalone_page)): ?>

        <?php include "view/{$page}.php" ?>
        <?php else: ?>

    <!-- Overlay pour mobile -->
    <div id="overlay" class="overlay"></div>
<?php
// if (isset($_SESSION['user_id'])) {
    include 'View/components/aside.php';
// }

?>

    <!-- Contenu Principal -->
    <div class="main-content">
      <!-- En-tête du contenu principal -->
         
    <?php include 'view/components/header.php'; ?>
            <?php
            if ($page === '404') {
            echo '<h2>404 page non trouvée</h2>';

        } elseif (is_string($page)) {
            
            include "view/{$page}.php";

            } else {
            echo "<h2>Erreur : type de page non reconnu</h2>";
     }

            ?> <?php endif; ?>
       
      
    

    </div>
    <script src="public/assets/js/script.js"></script>
  </body>
</html>
