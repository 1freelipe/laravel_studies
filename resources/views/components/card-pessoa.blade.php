 <div class="card p-3 my-3">
    <h3 class="{{ $colorName() ? 'text-info' : 'text-danger'}}" >{{ $person }}</h3>
    <hr>
    <p>Linguas que domina:</p>
    <ul>
        @foreach ($languages as $language)
            <li class="text-warning">{{ $language }}</li>
        @endforeach
    </ul>
 </div>
