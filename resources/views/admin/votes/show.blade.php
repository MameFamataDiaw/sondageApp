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
            <div class="col-lg-12">
                <div class="block">
                    <div class="title"><strong>Détails des votes pour le "{{ $programme->titre }}"</strong></div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Utilisateur</th>
                                    <th>Type de vote</th>
                                    <th>Date du vote</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($votes as $vote)
                                    <tr>
                                        <td>{{ $vote->user->name }}</td>
                                        <td>{{ $vote->vote_type }}</td>
                                        <td>{{ $vote->created_at }}</td>
                                        <td>
                                            {{-- <a href="{{ route('admin.votes.show', $vote->id) }}" class="btn btn-info">Détails</a> --}}
                                            {{-- <button class="btn btn-danger" onclick="confirmation(event)">Supprimer</button> --}}
                                            <a href="{{url('/deleteVote',$vote->id)}}" class="btn btn-danger" onclick="confirmation(event)">Supprimer</a>
                                        </td>  
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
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
              title: "Etes-vous sure de vouloir supprimer ce vote ?",
              text: "Vous ne pourrez pas revenir en arrière !",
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
    