<!DOCTYPE html>
<html>
  <head> 
    <base href="/public">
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
                <div class="title"><strong>Programmes de {{ $candidat->prenom }} {{ $candidat->nom }} par secteur</strong></div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Secteur</th>
                                <th>Titre</th>
                                <th>Contenu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($programmesParSecteur as $programme)
                                <tr>
                                    <td>{{ $programme->secteur->nomSecteur }}</td>
                                    <td>{{ $programme->titre }}</td>
                                    <td>
                                      {{ Str::limit($programme->contenu, 5) }}
                                      @if (strlen($programme->contenu) > 5)
                                          <a href="{{ route('user.detailsProgrammeUser', $programme->id) }}">Voir le contenu</a>
                                      @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
      </div>
        @include('user.footer')
  </body>
</html>