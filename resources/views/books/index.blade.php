<h1>Books</h1>

<ul>
@foreach($books as $book)
    <li>
        <a href="{{ url('/books/' . $book->id) }}">
            {{ $book->title }}
        </a>
    </li>
@endforeach
</ul>
