

<x-layout>
  <x-slot:title>
    {{ $diary->title }}
  </x-slot:title>
  <h1>{{ $diary->title }}</h1>
</x-layout>
               
        
       
        <a href="/diaries/{diary}/edit" >Atjaunot ierakstu</a>
              
        @error("completed")
        <p>{{ $message }}</p>
        @enderror
        <form action="{{$diary->id}}" method="POST">
        @csrf
        @method ("delete")
        <button>Delete</button>
    </form>

</html>