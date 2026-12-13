<form action="{{ route('book.update', $dataeditbook->id_book) }}" method="POST">
    @csrf
    @method('PUT')
    <h3>Edit Book</h3>
    <label for=title>Title</label>
    <input type="text" name="title" value="{{ $dataeditbook->title }}"><br>
    <label for=author>Author</label>
    <input type="text" name="author" value="{{ $dataeditbook->author }}"><br>
    <label for=stock>Stock</label>
    <input type="number" name="stock" value="{{ $dataeditbook->stock }}"><br>
    <button type="submit">Update</button>
    <a href="{{ route('book.index') }}">Back</a>
</form>
