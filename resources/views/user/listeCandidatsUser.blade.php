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
            <div class="title"><strong>Liste des candidats</strong></div>
            <div class="table-responsive">
                <table class="table">
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Prenom</th>
                        <th>Nom</th>
                        <th>Nom parti</th>
                        {{-- <th>Ajoute par</th>
                        <th>Utilisateur</th>
                        <th>ID utilisateur</th> --}}
                    </tr>
                    @foreach ($candidat as $candidats)
                    <tr>
                        <td>{{$candidats->id}}</td>
                        <td>
                            <img src="" alt="">
                        </td>
                        <td>{{$candidats->prenom}}</td>
                        <td>{{$candidats->nom}}</td>
                        <td>{{$candidats->parti}}</td>
                        <td>
                          <a href="{{ route('user.programmesParCandidat', $candidats->id) }}" class="btn btn-primary">Voir les programmes</a>
                      </td>
                    </tr>
                    @endforeach
                </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    @include('user.footer')
  </body>
</html>