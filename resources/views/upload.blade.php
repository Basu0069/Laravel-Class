


<!-- show error  -->
 @if($errors->any())
 <p style="color:red;">{{ $errors->first() }}</p>
 @endif



<!-- upload file  -->
 <form action= "{{ route('file.upload') }}" method="POST" enctype="multipart/form-data">
     @csrf
     <input type="file" name="file">
     <button type="submit">Upload</button>
 </form>


 <!-- show uploaded file  -->
 @if(session('file'))
 <p>File uploaded successfully </p>
 @endif


 <img src="{{ asset('storage/'.session('file')) }}" width="200">

 <p>
    <a href="{{ asset('storage/'.session('file')) }}">View file</a>
 </p>
 @endif 


</body>
</html>
