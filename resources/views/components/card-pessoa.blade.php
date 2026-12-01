 <div class="card p-3 my-3">
    <h3>{{ $peopleName }}</h3>
    <hr>
    <p>Linguas que domina:</p>
    <ul>
        @foreach ($peopleLanguages as $language)
            <li class="text-warning">{{ $language }}</li>
        @endforeach
    </ul>
 </div>
