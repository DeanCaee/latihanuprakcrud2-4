<form action="{{ route('book.store') }}" method="POST">
    @csrf
    <h3>Create Book</h3>
    <label for=title>Title</label>
    <input type="text" name="title"><br>
    <label for=author>Author</label>
    <input type="text" name="author"><br>
    <label for=stock>Stock</label>
    <input type="number" name="stock"><br>
    <button type="submit">Submit</button>
    <a href="{{ route('book.index') }}">Back</a>
</form>
