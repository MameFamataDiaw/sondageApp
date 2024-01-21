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

        <div class="col-lg-12">
          <div class="block">
              <div class="title"><strong>Liste des programmes par secteur</strong></div>
      
              @foreach ($programmesParSecteur->groupBy('secteur_id') as $secteurId => $programme)
                  <h3>{{ $programme->first()->secteur->nomSecteur }}</h3>
                  <div class="table-responsive">
                      <table class="table table-striped table-hover">
                          <thead>
                              <tr>
                                  <th>#</th>
                                  <th>Titre</th>
                                  <th>Nom du candidat</th>
                                  <th>Supprimer</th>
                                  <th>Modifier</th>
                                  
                              </tr>
                          </thead>
                          <tbody>
                              @foreach ($programme as $programmes)
                                  <tr>
                                      <td>{{ $programmes->id }}</td>
                                      <td>{{ $programmes->titre }}</td>
                                      <td>{{ $programmes->candidat_id }}</td>
                                      {{-- <td>
                                            {{ Str::limit($programmes->contenu, 10) }}
                                            @if (strlen($programmes->contenu) > 10)
                                                <a href="{{ route('admin.programmes.details', $programmes->id) }}">Voir plus</a>
                                            @endif
                                        </td> --}}
                                      <td>
                                          <a href="{{ url('deleteProgramme', $programmes->id) }}" class="btn btn-danger"
                                              onclick="confirmation(event)">Supprimer</a>
                                      </td>
                                      <td>
                                          <a href="{{ url('modifierProgramme', $programmes->id) }}"
                                              class="btn btn-success">Modifier</a>
                                      </td>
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