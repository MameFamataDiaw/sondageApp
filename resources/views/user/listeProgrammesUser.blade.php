<!DOCTYPE html>
<html>
  <head>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" 
    integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" 
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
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
                                  <th>Action</th>
                                  <th>Action</th>
                              </tr>
                          </thead>
                          <tbody>
                              @foreach ($programme as $programmes)
                                  <tr>
                                      <td>{{ $programmes->id }}</td>
                                      <td>{{ $programmes->titre }}</td>
                                      <td>{{ $programmes->candidat->nom }}</td>
                                      <td>
                                        {{ Str::limit($programmes->contenu, 5) }}
                                        @if (strlen($programmes->contenu) > 5)
                                            <a href="{{ route('user.detailsProgrammeUser', $programmes->id) }}">Voir plus</a>
                                        @endif
                                      </td>
                                      <td>
                                        <span id="likes{{ $programmes->id }}">{{ $programmes->likes }}</span>
                                      </td>
                                      <td>
                                        <span id="dislikes{{ $programmes->id }}">{{ $programmes->dislikes }}</span>
                                      </td>
                                      <td>
                                        <button class="btn btn-primary" onclick="likeProgramme({{ $programmes->id }})">J'aime</button>
                                      </td>
                                      <td>
                                        <button class="btn btn-primary" onclick="dislikeProgramme({{ $programmes->id }})">Je n'aime pas</button>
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
          function likeProgramme(programmeId) {
            axios.post(`/like/${programmeId}`)
                .then(response => {
                    if (response.data.alreadyVoted) {
                        showAlert("Erreur", "Vous avez déjà voté pour ce programme.","error");
                    } else {
                        updateLikes(programmeId, response.data.likes);
                        showAlert("Succès!", "Vous avez aimé ce programme.", "success");
                    }
                })
                .catch(error => {
                    handleVoteError(error);
                });
          }
      
          function dislikeProgramme(programmeId) {
            axios.post(`/dislike/${programmeId}`)
                .then(response => {
                    if (response.data.alreadyVoted) {
                        showAlert("Erreur", "Vous avez déjà voté pour ce programme.","error");
                    } else {
                        updateDislikes(programmeId, response.data.dislikes);
                        showAlert("Succès!", "Vous n'avez pas aimé ce programme.", "success");
                    }
                })
                .catch(error => {
                    handleVoteError(error);
                });
        }
      
          function updateLikes(programmeId, likesCount) {
              document.getElementById(`likes${programmeId}`).innerText = likesCount;
          }
      
          function updateDislikes(programmeId, dislikesCount) {
            
              document.getElementById(`dislikes${programmeId}`).innerText = dislikesCount;
          }
      
          function handleVoteError(error) {
              // Gérer les erreurs ici
              console.error('Erreur lors de la requête Ajax :', error);
              showAlert("Erreur", "Une erreur s'est produite lors du vote.","error");
          }

          function showAlert(title, message, type) {
              swal(title, message, type);
          }
      </script>
      

        {{-- <script>
            function likeProgramme(programmeId) {
            axios.post(`/like/${programmeId}`)
                .then(response => {
                    updateLikes(programmeId, response.data.likes);
                    swal("Succès!", "Vous avez aimé ce programme.", "success");
                })
                .catch(error => {
                  handleVoteError(error);
                });
            }

            function dislikeProgramme(programmeId) {
              axios.post(`/dislike/${programmeId}`)
                  .then(response => {
                      updateDislikes(programmeId, response.data.dislikes);
                      swal("Succès!", "Vous n'avez pas aimé ce programme.", "success");
                  })
                  .catch(error => {
                    handleVoteError(error);
                  });
            }
            function updateLikes(programmeId, likesCount) {
                document.getElementById(`likes${programmeId}`).innerText = likesCount;
            }

            function updateDislikes(programmeId, dislikesCount) {
                document.getElementById(`dislikes${programmeId}`).innerText = dislikesCount;
            }

            function handleVoteError(error) {
                // Gérer les erreurs ici
                console.error('Erreur lors de la requête Ajax :', error);
                swal("Erreur", "Une erreur s'est produite lors du vote.", "error");
            }
        </script> --}}
  </body>
</html>