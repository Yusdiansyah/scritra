<h1>{{ $book->title }}</h1>
<p>Author: {{ $book->author }}</p>

<h2>Chapters</h2>

<ul>
    @foreach($book->chapters as $chapter)
        <li>
            <a href="{{ url('/books/' . $book->id . '/chapters/' . $chapter->id) }}">
                Chapter {{ $chapter->chapter_index }} - {{ $chapter->chapter_title }}
            </a>
        </li>
    @endforeach
</ul>
