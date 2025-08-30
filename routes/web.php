<?php
return [
    '/' => ['Dashboardcontroller','analyses'],
    '/index' => ['Dashboardcontroller','analyses'],
    '/analyses' => ['Userscontroller','analyses'],
    '/accueil' => ['Accueilcontroller','accueil'],  // page d'accueil ou inscription
    '/register' => ['Userscontroller','register'],  // traitement du formulaire d'inscription
    '/login' => ['Userscontroller','login'],
    '/logout' => ['Userscontroller','logout'],
    '/verifier' => ['Userscontroller','verifyCode'],
    '/verification' => ['Userscontroller','verification'],
    '/resendCode' => ['Userscontroller','resendCode'],
    '/analyze'=>['Dashboardcontroller','analyze'],
    '/forgotpassword'=>['Userscontroller','forgotPassword'],
    '/sendresetcode'=>['Userscontroller','sendResetCode'],
    '/verify_reset_code'=>['Userscontroller','verifyResetCode'],
    '/new_password'=>['Userscontroller','resetPassword'],
    '/resetpassword'=>['Userscontroller','resetPasswordPage'],
    "/verificationpassword"=>['Userscontroller','verification'],
    "/supprimer_analyse"=>['Dashboardcontroller','supprimer_analyse']

];

?>