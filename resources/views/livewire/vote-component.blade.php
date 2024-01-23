{{-- <div>
@foreach ($programme as $programmes)
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Nom du candidat</th>
                <th>Contenu du programme</th>
                <th>Likes</th>
                <th>Dislikes</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($programme as $programmes)
                <tr>
                    <td>{{ $programmes->id }}</td>
                    <td>{{ $programmes->titre }}</td>
                    <td>{{ $programmes->candidat_id }}</td>
                    <td>
                      {{ Str::limit($programmes->contenu, 5) }}
                      @if (strlen($programmes->contenu) > 5)
                          <a href="{{ route('user.detailsProgrammeUser', $programmes->id) }}">Voir plus</a>
                      @endif
                    </td>
                    <td>{{ $programmes->likes }}</td>
                    <td>{{ $programmes->dislikes }}</td>
                    <button wire:click="like({{ $programmes->id }})">J'aime</button>
                    <button wire:click="dislike({{ $programmes->id }})">Je n'aime pas</button>
                    
            @endforeach
        </tbody>
    </table>
</div>
@endforeach
</div> --}}
