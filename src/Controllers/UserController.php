<?php
namespace App\Controllers;
use App\Models\User;
class UserController {
 private User $model;function __construct(User $model){$this->model=$model;}
 function index(): void {requireRole(['admin']);$rows=$this->model->all();$judul='Kelola Pengguna';$zona='user';require VIEW_PATH.'User/index.php';}
 function store(): void {requireRole(['admin']);requirePost();verifyCsrfToken($_POST['csrf_token']??'');$ok=$this->model->create(trim($_POST['nama']),trim($_POST['username']),$_POST['password'],$_POST['role']);setFlash($ok?'success':'danger',$ok?'Pengguna ditambahkan.':'Gagal menambah pengguna; username mungkin sudah dipakai.');header('Location: index.php?module=user');exit;}
 function delete(): void {requireRole(['admin']);requirePost();verifyCsrfToken($_POST['csrf_token']??'');$ok=$this->model->delete((int)$_POST['iduser']);setFlash($ok?'success':'danger',$ok?'Pengguna dihapus.':'Gagal menghapus pengguna.');header('Location: index.php?module=user');exit;}
}