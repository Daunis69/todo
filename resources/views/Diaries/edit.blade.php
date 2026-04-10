<x-layout>
    <x-slot:title>Edit Diaries</x-slot:title>

    <h1>Edit dieries</h1>

    <form method="POST" action="/diaries/{{ $diary->id }}">
        @csrf
        @method('PUT')

        <label>
            Content
            <input type="text" name="content" value="{{ old('content', $diary->content) }}">
        </label>
        
        
        <label>
          Izpildīts:
          <input name="completed" type="hidden" value="0">
          <input name="completed" type="checkbox" value="1" {{ old('completed', $diary->completed) ? 'checked' : '' }}>
        </label>
                
                   
        <button type="submit">Save</button>
            @error("completed")
            <p>{{ $message }}</p>
            @enderror
    </form>
</x-layout>