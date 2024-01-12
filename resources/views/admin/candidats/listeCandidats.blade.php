<!DOCTYPE html>
<html>
  <head> 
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

        <div class="card">
            <div class="card-header">
                <h1>Liste des candidats</h1>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Prenom</th>
                        <th>Nom</th>
                        <th>Nom parti</th>
                        <th>Programme</th>
                        <th>Ajoute par</th>
                        <th>Utilisateur</th>
                        <th>ID utilisateur</th>
                        <th>Supprimer</th>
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
                        <td>{{$candidats->programme}}</td>
                        <td>{{$candidats->name}}</td>
                        <td>{{$candidats->usertype}}</td>
                        <td>{{$candidats->user_id}}</td>
                        <td>
                            <a href="{{url('deleteCandidat',$candidats->id)}}" class="btn btn-danger" onclick="return confirm('Are you sure to delete this ?')">Supprimer</a>
                        </td>
                    </tr>
                    @endforeach
                    
                </table>
            </div>
        </div>
      </div>
        @include('admin.footer')
  </body>
</html>