<!DOCTYPE html>
<html>
  <head>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" 
    integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" 
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @include('user.css')
  </head>
  <body>
    <header class="header">   
      @include('user.header')
    </header>

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('user.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="col-lg-12">
          <div class="block">
              <div class="title"><strong>Liste des programmes par secteur</strong></div>
      
              @foreach ($programme->groupBy('secteur_id') as $secteurId => $programme)
                  <h3>{{ $programme->first()->secteur->nomSecteur }}</h3>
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
                                  {{-- <th>Aimer</th>
                                  <th>Ne pas aimer</th>
                                  <th>votes positifs</th>
                                  <th>votes negatifs</th> --}}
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
                                      {{-- <td>{{ $programmes->votes_positifs }}</td>
                                      <td>{{ $programmes->votes_negatifs }}</td>
                                      <td>
                                        @if (auth()->check() && auth()->user()->votes && auth()->user()->votes->where('programme_id', $programmes->id)->isEmpty())
                                            <form method="post" action="{{ route('voterPositif', $programmes->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-success">J'aime</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td>
                                        @if (auth()->check() && auth()->user()->votes && auth()->user()->votes->where('programme_id', $programmes->id)->isEmpty())
                                            <form method="post" action="{{ route('voterNegatif', $programmes->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-danger">Je n'aime pas</button>
                                            </form>
                                        @endif
                                    </td> --}}
                                    </tr>
                              @endforeach
                          </tbody>
                      </table>
                  </div>
              @endforeach
      
          </div>
      </div>
      
      </div>
        @include('admin.footer')
  </body>
</html>