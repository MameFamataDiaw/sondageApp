<!DOCTYPE html>
<html>
  <head> 

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" 
    integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" 
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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
                        <th>Ajoute par</th>
                        <th>Utilisateur</th>
                        <th>ID utilisateur</th>
                        <th>Voir programme</th>
                        <th>Supprimer</th>
                        <th>Modifier</th>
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
                        <td>{{$candidats->name}}</td>
                        <td>{{$candidats->usertype}}</td>
                        <td>{{$candidats->user_id}}</td>
                        <td>
                          <a href="{{ route('programmeParCandidatA', $candidats->id) }}" class="btn btn-primary">Voir les programmes</a>
                      </td>
                        <td>
                            <a href="{{url('deleteCandidat',$candidats->id)}}" class="btn btn-danger" onclick="confirmation(event)">Supprimer</a>
                        </td>
                        <td>
                          <a href="{{url('modifierCandidat',$candidats->id)}}" class="btn btn-success">Modifier</a>
                        </td>
                    </tr>
                    @endforeach
                    
                </table>
            </div>
        </div>
      </div>
        @include('admin.footer')

        <script>
          function confirmation(ev) {
            ev.preventDefault();
            var urlToRedirect = ev.currentTarget.getAttribute('href');
            console.log(urlToRedirect);
            swal({
                title: "Are you sure to Delete this candidat",
                text: "You will not be able to revert this!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willCancel) => {
                if (willCancel) {
                    window.location.href = urlToRedirect;
                }
            });
        }
    </script>

  </body>
</html>