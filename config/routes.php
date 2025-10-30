<?php

use Libs\System\File;
use Libs\Web\Route;


// Route::get('hello', function(){
//     return "Hello";
// });

// Route::get('hai', new File('be/hai'));
// Route::get('oke', new File('be/oke'));
// Route::get('test', [Be\Auth\LoginController::class, 'index']);
    
Route::get('/', function(){
    header('location: /dashboard');
    die;
});

Route::get('login', new File('fe/auth/login', true));
Route::post('login', [Be\Auth\LoginController::class, 'login']);

// Route::get('add-admin', function(){
//     \Libs\Database\DB::table('users')->insert([
//         'code' => 'admin',
//         'name' => 'admin',
//         'username' => 'admin',
//         'password' => 'admin',
//         'level' => 'admin'
//     ]);
// });

Route::beforeEnter('sessionRequired')->get('dashboard', new File('fe/admin/dashboard', true));
Route::beforeEnter('sessionRequired')->get('reports', new File('fe/admin/reports', true));
Route::beforeEnter('sessionRequired')->get('report-data', new File('be/report-data', true));
Route::beforeEnter('sessionRequired')->get('report-data-statistic', new File('be/report-data-statistic', true));
Route::beforeEnter('sessionRequired')->get('users', new File('fe/admin/users', true));

Route::beforeEnter('sessionRequired')->get('user', [Be\UserController::class, 'show']);
Route::beforeEnter('sessionRequired')->post('users', [Be\UserController::class, 'store']);
Route::beforeEnter('sessionRequired')->put('users', [Be\UserController::class, 'update']);
Route::beforeEnter('sessionRequired')->delete('users', [Be\UserController::class, 'delete']);

Route::beforeEnter('sessionRequired')->get('variables', new File('fe/admin/variables', true));
Route::beforeEnter('sessionRequired')->get('variable', [Be\VariableController::class, 'show']);
Route::beforeEnter('sessionRequired')->post('variables', [Be\VariableController::class, 'store']);
Route::beforeEnter('sessionRequired')->put('variables', [Be\VariableController::class, 'update']);
Route::beforeEnter('sessionRequired')->delete('variables', [Be\VariableController::class, 'delete']);

Route::beforeEnter('sessionRequired')->get('rules', new File('fe/admin/rules', true));
Route::beforeEnter('sessionRequired')->get('rule', [Be\RuleController::class, 'show']);
Route::beforeEnter('sessionRequired')->post('rules', [Be\RuleController::class, 'store']);
Route::beforeEnter('sessionRequired')->put('rules', [Be\RuleController::class, 'update']);
Route::beforeEnter('sessionRequired')->delete('rules', [Be\RuleController::class, 'delete']);

Route::beforeEnter('sessionRequired')->get('sahams', new File('fe/admin/saham', true));
Route::beforeEnter('sessionRequired')->get('saham', [Be\SahamController::class, 'show']);
Route::beforeEnter('sessionRequired')->post('sahams', [Be\SahamController::class, 'store']);
Route::beforeEnter('sessionRequired')->put('sahams', [Be\SahamController::class, 'update']);
Route::beforeEnter('sessionRequired')->delete('sahams', [Be\SahamController::class, 'delete']);

Route::beforeEnter('sessionRequired')->get('logout', [Be\Auth\LoginController::class, 'logout']);