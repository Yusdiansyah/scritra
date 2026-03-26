<h1>{{ $book->title }}</h1>
<p>Author: {{ $book->author }}</p>

<h2>Chapter {{ $chapter->chapter_index }} - {{ $chapter->chapter_title }}</h2>

@foreach($chapter->chunks as $chunk)
    <p>{{ $chunk->text }}</p>
@endforeach
