<!DOCTYPE html>
<html>
  <head> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" 
    integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" 
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <base href="/public">
    @include('admin.css')
  </head>
  <body>
    <header class="header">   
      @include('admin.header')
    </header>

    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        @if (session()->has('message'))
        <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
            {{session()->get('message')}}
        </div>
            
        @endif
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
                                <th colspan="2">Nb. de votes</th>
                                <th>Supprimer</th>
                                <th>Modifier</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($programmesParSecteur as $programme)
                                <tr>
                                    <td>{{ $programme->secteur->nomSecteur }}</td>
                                    <td>{{ $programme->titre }}</td>
                                    <td>{{ $programme->contenu }}</td>
                                    <td>{{ $programme->votes->count() }}</td>
                                    <td>
                                        <a href="{{ route('programme.votes', $programme->id) }}">Voir les votes</a>
                                    </td>
                                    <td>
                                        <a href="{{ url('deleteProgramme', $programme->id) }}" class="btn btn-danger"
                                            onclick="confirmation(event)">Supprimer</a>
                                    </td>
                                    <td>
                                        <a href="{{ url('modifierProgramme', $programme->id) }}"
                                            class="btn btn-success">Modifier</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
      </div>
        @include('admin.footer')
  </body>
</html>