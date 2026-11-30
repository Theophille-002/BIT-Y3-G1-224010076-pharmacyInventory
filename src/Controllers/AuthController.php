<?php
namespace App\Controllers;
use App\Models\User;
use App\Support\Auth;
class AuthController {
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD']==='POST') { \post_only(); \verify_post_csrf();
            $email=trim($_POST['email']??''); $password=$_POST['password']??''; $user=(new User())->findByEmail($email);
            if ($user && password_verify($password,$user['password_hash'])) { Auth::login($user); \flash('success','Welcome back, '. $user['username'].'.'); \redirect('index.php'); }
            \flash('error','Invalid email address or password.');
        }
        \render('auth/login',['title'=>'Sign in','csrf'=>\App\Support\Csrf::token()]);
    }
    public function register(): void {
        $users=new User();
        if ($_SERVER['REQUEST_METHOD']==='POST') { \post_only(); \verify_post_csrf();
            $username=trim($_POST['username']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
            $errors=[]; if ($username==='') $errors[]='Username is required.'; if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email.'; if (strlen($password)<8) $errors[]='Password must contain at least 8 characters.';
            if ($users->findByEmail($email)) $errors[]='That email is already registered.';
            if (!$errors) { $role=$users->count()===0?'admin':'staff'; $users->create($username,$email,$password,$role); \flash('success','Account created. You can now sign in.'); \redirect('index.php?route=login'); }
            \flash('error',implode(' ',$errors));
        }
        \render('auth/register',['title'=>'Create account','csrf'=>\App\Support\Csrf::token()]);
    }
    public function logout(): void { \post_only(); \verify_post_csrf(); Auth::logout(); \flash('success','You have signed out.'); \redirect('index.php?route=login'); }
}
