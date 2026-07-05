<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Controllers
use App\Http\Controllers\UserController;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProductController;
Use App\Http\Controllers\StudentController1;

// invoke
Route::get('/user', [UserController::class, 'index']);
Route::get('/hello', HelloController::class);

// student form 
Route::get('/studentform', function () {
    return view('studentform');
});
Route::post('/students/store', [StudentController::class, 'store']);


// product form 
Route::get('/product', [ProductController::class, 'showForm']);
Route::post('/product-submit', [ProductController::class, 'handleForm']);


// basic routing 
Route::get('/basic', function () {
    return 'hello world';
});

Route::get('/names', function () {
    $name1 = "ABC";
    $name2 = "XYZ";
    echo "the first name is " . $name1 . "<br>";
    echo "the second name is " . $name2 . "<br>";
});

Route::get('/details', function () {
    return ['name' => 'ABC', 'age' => 25, 'city' => 'New York'];
});

Route::get('/stuff', function () {
    $product = [
        'type' => 'Smartphone',
        'model' => "Samsung",
        'cost' => 20000
    ];
    return $product;
});


// Route parameters 
Route::get('/add/{num1}/{num2}', function ($num1, $num2) {
    $result = $num1 + $num2;
    return "The sum is $result";
});

Route::get('/person/{name}', function ($name) {
    return $name;
});

Route::get('person2/{name}', function ($name = null) {
    return $name;
});

Route::get('person3/{name?}', function ($name = "LPU") {
    $name = "ABC";
    return $name;
});

Route::get('/grade/{marks}', function ($marks) {
    if ($marks >= 80 && $marks <= 100) return "A grade";
    else if ($marks >= 60) return "Grade B";
    else if ($marks >= 40) return "Grade C";
    else if ($marks >= 0) return "Failed";
    else return "Invalid marks";
});


// Working with views 
Route::get('/test', function () {
    return view('test');
});

Route::view('/pd', 'test1', [
    "name" => "ABC",
    "profession" => "Trainer"
]);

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

Route::get('/pd2', function () {
    return view('test1')
        ->with('name', "Manoj")
        ->with('profession', 'Dr');
});


// Redirects
Route::get('/redirect1', function () {
    return view('test');
});
Route::redirect('/testredirect1', '/redirect1');

Route::get('/redirect2/{name}', function ($name) {
    return $name;
});
Route::redirect('/testredirect2/{name}', '/redirect2/{name}');

Route::get('/redirect3/{name?}', function ($name = null) {
    return $name;
})->name('redirect3');

Route::get('/testredirect3/{name?}', function () {
    return redirect()->route('redirect3', ["name" => "abc"]);
});

Route::get('/redirect4/{name?}/{profession?}', function ($name = "Ashu", $profession = "Trainer") {
    return view('test1', ['name' => $name, 'profession' => $profession]);
});
Route::redirect('/testredirect4/{name?}/{profession?}', '/redirect4/{name?}/{profession?}');

Route::get('/redirectroute', function () {
    return redirect()->away('https://www.google.com');
});


// Headers
Route::get('home', function () {
    return response('hello world', 200)
        ->header('Content-type', 'text/plain');
});

Route::get('/multipleheaders', function () {
    return response('This is multiple headers')
        ->header("X-Custom-header-1", 'Value1')
        ->header("X-Custom-header-2", 'Value2')
        ->header("X-Custom-header-3", 'Value3');
});

Route::get('jsonHeaders', function () {
    return response()
        ->json(['message' => 'This is a message'])
        ->header("X-Custom-Header", 'CustomValue');
});

Route::get('/head', function () {
    return response()
        ->view('test1', ['name' => 'John Doe', 'profession' => 'Developer'])
        ->header('Content-Type', 'text/html');
});

Route::get('/setcookie', function () {
    return response()
        ->cookie('example_cookie', 'ExampleValue', 1);
});


// ===== YOUR REGISTRATION FORM =====

Route::get('/form', function () {
    return view('form');
});

Route::post('/submit-form', [StudentController1::class, 'submit']);



// -------TEmplate Inheritance 
Route::get('/home', function(){
    return view('home');
});


// Task---- With the help of Template  Inheritance, Create 3 differ routes whch should  extend 1 layout 


// ------ADvanced Routing 
// Nameed Routing 


Route::get('/homee',function(){
    return "Home Page";
})->name('homee');


// Parameter Constraint 
Route::get('/user/{id}', function($id){
    return "User Id :". $id;
})->where('id', '[0-9]+');



// Route Prefixing 
Route::prefix('admin')->group(function(){
Route::get('/dashboard', function(){
    return "Admin Users";
});

});



// Use App\Http\Controllers\UserController;

Route::get('/student', [UserController::class, 'create']);
Route::post('/student', [UserController::class, 'store']);

Route::get('/student/edit/{id}', [UserController::class, 'edit']);
Route::get('/student/update/{id}', [UserController::class, 'update']);

//  Cuetom validation 

use App\Http\Controllers\TestController;
Route::get('/test', [TestController::class, 'form']);
Route::post('/test', [TestController::class, 'submit']);






// Create a forma dn apply validation 
// form should not be eempty 
//min length will be 3 for name 
// emai; required and value of email = "abc@gmail.com"



// Repopulating Form 
Route::get('/user/profile', [UserrController::class, 'form']);
Route::post('/user',[UserrController::class, 'submit']);









use App\Http\Controllers\FileController;

// Show Form 
Route::get()



// Cookie and session 
// use Illuminate\Http\Request 

Route::get('/',function(){
    return view('cookieSession')
})

// Store session and cookie 
Route::post('/store',function(Request $request){
    // store the session 
    session(['username' =>$request->name]);

    // Create a cookie 
    $cookie = Cookie::make('user_cookie',$request->name,60);
    return redirect('/show')->withCookie($cookie);
});


// Retrieve the data from Cookie and session 
Route::get('/show',function(Request $request){
    $sessionData = session('username');
    $cookieData = $request->cookie('user_cookie');
    return view('show', compact('sessionData', 'cookieData'));
})




use Illuminate\Support\Facades\Mail;
use App\Mail\testMail;

Route::get('/send-mail', function())



// php artisan config:clear 
// php artisan view:clear 
// php artisan cache:clear 
// composer dumb-autoload 


// Through an email send a formal invitaion to sutdent for a atechincL EVENT 

// Databases 
use App\Http\Controllers\StudentController; 

Route::get('/',[StudentController::class,'index']);
Route::get('/create',[StudentController::class,'create']); //form 


Route::post('/store',[StudentController::class,'store']); //insert data ;

Route::get('/edit/{id}',[StudentController::class,'edit']); //edit ]]

Route::post('/update/{id}',[StudentController::class,'update']); //update

Route::get('/delete/{id}',[StudentController::class,'<delete></delete>']); //delete