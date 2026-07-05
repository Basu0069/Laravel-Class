<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Student Registraion FOrm</h2>
    <form method= "POST" action="/student-form">
        @csrf 
        <!--  -->
        Name: 
        <input type="text" name="name" value = " {{ old('name') }}">
        @error('name') <div style="color:red">{{ $message }} </div>
        @enderror
        <br><br> 


        <!--  -->
        Email:
        <input type="email" name="email" value = " {{ old('email') }}">
        @error('email') <div style="color:red">{{ $message }} </div>
        @enderror
        <br><br>

        <!--  -->
        Gender:
        <input type="radio" name="gender" value="male" {{ old('gender') == 'male' ? 'checked' : '' }}> Male
        <input type="radio" name="gender" value="female" {{ old('gender') == 'female' ? 'checked' : '' }}> Female
        @error('gender') <div style="color:red">{{ $message }} </div>
        @enderror

        <!--  -->
        Course: 
        <select name="course"> 
            <option value = " " > Select</option> 
            <option value = "math" {{ old('course') == 'math' ? 'selected' : '' }}> Math</option>
            <option value = "science" {{ old('course') == 'science' ? 'selected' : '' }}> Science</option>
            <option value = "history" {{ old('course') == 'history' ? 'selected' : '' }}> History</option>
        </select>
        @error('course') <div style="color:red">{{ $message }} </div>
        @enderror

        <!--  -->
        Hobbies: 
        <input type = "checkbox" name="hobbies[]" value= "reading" {{ in_array('reading', old('hobbies', [])) ? 'checked' : '' }}> Reading
        <input type = "checkbox" name="hobbies[]" value= "traveling" {{ in_array('traveling', old('hobbies', [])) ? 'checked' : '' }}> Traveling
        <input type = "checkbox" name="hobbies[]" value= "sports" {{ in_array('sports', old('hobbies', [])) ? 'checked' : '' }}> Sports
        @error('hobbies') <div style="color:red">{{ $message }} </div>
        @enderror

        <!--  -->
        About : 
         <textarea name="about">{{ old('about') }}</textarea>
        @error('about') <div style="color:red">{{ $message }} </div>
        @enderror

        <!-- COMPLETE ROUTING  -->
         <!-- with get and post- route name is ' student-form -->
    </form>
</body>
</html>