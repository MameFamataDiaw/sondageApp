<!DOCTYPE html>
<html>
  <head>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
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
                                            <a href="{{ route('user.detailsProgrammeUser', $programmes->id) }}">Voir le contenu</a>
                                        @endif
                                      </td>
                                      <td>
                                        <span id="likes{{ $programmes->id }}">{{ $programmes->likes }}</span>
                                      </td>
                                      <td>
                                        <span id="dislikes{{ $programmes->id }}">{{ $programmes->dislikes }}</span>
                                      </td>
                                      <td>
                                        <button class="btn btn-primary" onclick="voteProgramme({{ $programmes->id }}, 'like')">J'aime</button>
                                      </td>
                                      <td>
                                        <button class="btn btn-primary" onclick="voteProgramme({{ $programmes->id }}, 'dislike')">Je n'aime pas</button>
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
          let voteInProgress = false;
      
          function voteProgramme(programmeId, voteType) {
              if (voteInProgress) {
                  showAlert("Erreur", "Vous avez déjà voté pour ce programme.", "error");
                  return;
              }
      
              voteInProgress = true;
      
              axios.post(`/${voteType}/${programmeId}`)
                  .then(response => {
                      if (response.data.alreadyVoted) {
                          showAlert("Erreur", "Vous avez déjà voté pour ce programme.", "error");
                      } else {
                          // Mettre à jour les likes et dislikes sur la vue
                          updateVotes(programmeId, response.data.likes, response.data.dislikes);
                          showAlert("Succès!", `Vous avez ${voteType === 'like' ? 'aimé' : 'n\'avez pas aimé'} ce programme.`, "success");
                      }
                  })
                  .catch(error => {
                      handleVoteError(error);
                  })
                  .finally(() => {
                      voteInProgress = false;
                  });
          }
      
          function updateVotes(programmeId, likesCount, dislikesCount) {
              document.getElementById(`likes${programmeId}`).innerText = likesCount;
              document.getElementById(`dislikes${programmeId}`).innerText = dislikesCount;
          }
      
          function handleVoteError(error) {
              console.error('Erreur lors de la requête Ajax :', error);
              showAlert("Erreur", "Une erreur s'est produite lors du vote.", "error");
      
              console.log('Error object:', error);
              console.log('Error response data:', error.response.data);
              console.log('Error response status:', error.response.status);  
          }
      
          function showAlert(title, message, type) {
              Swal.fire(title, message, type);
          }
      </script>
  </body>
</html>