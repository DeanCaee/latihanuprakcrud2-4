<h3>Index Book</h3>

<table border=1 cellpadding=10 cellspacing=0>
    <thead>
        <tr>
            <th>Books Number</th>
            <th>Books Title</th>
            <th>Author</th>
            <th>Stock</th>
            <th colspan="2" ><a href="{{ route('book.create') }}">+Add book</a></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($databooks as $v)
    </tbody>
    <tr>
        <td>{{$loop ->iteration}}</td>
        <td>{{$v->title}}</td>
        <td>{{$v->author}}</td>
        <td>{{$v->stock}}</td>
        <td><form action="{{route('book.destroy',$v->id_book)}}" method="post" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <a href="{{route ('book.edit',$v->id_book)}}">EDIT</a>
        </td>
        <td>
            <button type="submit" onclick="return confirm('Yakin Menghapus Data?')">DELETE
        </td>
    </tr>
    @endforeach
</tbody>
</table>

