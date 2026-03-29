<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// invoke
use App\Http\Controllers\UserController;

Route::get('/user', [UserController::class, 'index']);

use App\Http\Controllers\HelloController;

Route::get('/hello', HelloController::class);

// student form 
use App\Http\Controllers\StudentController;

Route::get('/studentform',function(){
    return view('studentform');
});

Route::post('/students/store', [StudentController::class, 'store']);











// product form 


use App\Http\Controllers\ProductController;

Route::get('/product', [ProductController::class, 'showForm']);

Route::post('/product-submit', [ProductController::class, 'handleForm']);






// basic routing 
Route::get('/basic', function () {
    return 'hello world';
});

Route::get('/names',function(){

    $name1= "ABC";
    $name2= "XYZ";
    echo "the first name is " . $name1. "<br>";
    echo "the second name is " . $name2. "<br>";

});


Route::get('/details',function(){
    return ['name' => 'ABC', 'age' => 25, 'city' => 'New York'];
});

Route::get('/stuff', function(){
    $product = ['type' => 'Smartphone',
    'model' => "Samsung",
    'cost' => 20000];
    return $product;
});


// ROute parameters 
Route::get('/add/{num1}/{num2}', function (string $num1, string $num2){
    $result = $num1 + $num2;
    return "The sum is $result";
});

Route::get('/person/{name}',function($name){
    return $name;
});


// writing a greeting message for person visiting webpage. 

Route::get('person2/{name}', function($name=null){
    return $name; //giving values as null 
});




Route::get('person3/{name?}',function($name="LPU"){
    $name = "ABC";
    return $name;
});


Route::get('/grade/{marks}',function($marks){
    if($marks>=80 && $marks<=100){
        return "A grade";

    }
    else if ($marks>=60 && $marks<80){
        return "Grade B";
    }
    else if ($marks>=40 && $marks<60){
        return "Grade C";
    }
    else if ($marks>=0 && $marks<40){
        return "Failed";
    }

    else{
        return "Invalid marks";
    }

});


// Worrking with views 
Route::get('/test',function(){
    return view('test');

});

Route::view('/pd','test1',["name" => "ABC",
"profession"=> "Trainer"]);

// Create a Route that will display details of a abook 
// pass data ot the views 
// Name of the book 
// Price of book
// Author 
// Publication 
// Edition 



Route::get('/book', function () {
    $book = [
        'name' => 'Clean Code',
        'price' => 499,
        'author' => 'Robert C. Martin',
        'publication' => 'Prentice Hall',
        'edition' => '1st'
    ];

    return view('book', compact('book'));
});









Route::get('/pd2', function(){
    return view('test1')
    ->with('name',"Manoj")
    ->with('profession','Dr');

});



// Simple redirecting 

Route::get('/redirect1',function(){
    return view('test');
});


Route::redirect('/testredirect1', '/redirect1');


// Redirecting with parameters 
Route::get('/redirect2/{name}',function($name){
    return $name;
});


Route::redirect('/testredirect2/{name}', '/redirect2/{name}');

Route::get('/redirect3/{name?}',function($name=null){
    return $name;
})->name('redirect3');

Route::get('/testredirect3/{name?}',function(){
    return redirect()->route('redirect3', ["name"=> "abc"]);
});



// Redirecting views used 
Route::get('/redirect4/{name?}/{profession?}',function($name="Ashu", $profession="Trainer"){
    return view('test1',['name' =>$name, 'profession' =>$profession]);
});


Route::redirect('/testredirect4/{name?}/{profession?}', '/redirect4/{name?}/{profession?}');

// Redirect to external website  

Route::get('/redirectroute',function(){
    return redirect()->away('https://www.google.com');
});



// Attaching Headers

Route::get('home',function(){
    return response('hello world',200)
    ->header('Content-type', 'text/plain');
});


// multipleheaders 
Route::get('/multipleheaders',function(){

    return response('This is multiple headers')
    ->header("X-Custom-header-1",'Value1')
    ->header("X-Custom-header-2",'Value2')
    ->header("X-Custom-header-3",'Value3');
});



// json headers 
Route::get('jsonHeaders',function(){

    return response()
    ->json(['message' => 'This is a message'])
    ->header(["X-Custom-Header", 'CustomValue']);
});


Route::get('/head',function(){
    return response()
    ->view('test1',['name' => 'John Doe', 'profession' => 'Developer'])
    ->header('Content-Type','text/html');
    
});


Route::get('/setcookie',function(){
    return response()
    ->cookie('example_cookie','ExampleValue', 1);
});

// Create a view to display the details of student name ,registration no
// use redirectiing in it , details should be stored in a array 

























//  we are exectuting php artisan make:controller UserController 















