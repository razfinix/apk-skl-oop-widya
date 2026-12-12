<?php
namespace App\Controllers;
use App\Models\User;
class AuthController {
    private User $users;
    public function __construct(User $users){$this->users=$users;}
    public function login(): void {
        $error='';
        if($_SERVER['REQUEST_METHOD']==='POST'){
            verifyCsrfToken($_POST['csrf_token']??'');
            $u=$this->users->findByUsername(trim($_POST['username']??''));
            if($u && (int)$u['aktif']===1 && password_verify($_POST['password']??'',$u['password'])){
                session_regenerate_id(true);$_SESSION['auth']=['id'=>$u['iduser'],'nama'=>$u['nama'],'username'=>$u['username'],'role'=>$u['role']];
                header('Location: index.php?module=dashboard');exit;
            } $error='Username atau password tidak sesuai.';
        }
        $judul='Masuk Aplikasi SKL';require VIEW_PATH.'Auth/login.php';
    }
    public function logout(): void {$_SESSION=[];session_destroy();header('Location: index.php?module=auth&action=login');exit;}
}