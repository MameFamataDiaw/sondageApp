<div class="page-content">
    <div class="page-header">
      <div class="container-fluid">
        <h2 class="h5 no-margin-bottom">Dashboard</h2>
      </div>
    </div>
    {{-- <div class="card">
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
              </tr>
              @endforeach
        </table>
      </div>
    </div> --}}
    <section class="no-padding-bottom">
      <div class="container-fluid">
        <div class="row">
          @foreach ($candidat as $candidats)
            <div class="col-lg-4">
              <div class="user-block block text-center">
                <div class="avatar"><img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                  <div class="order dashbg-2">1st</div>
                </div><a href="#" class="user-title">
                  <h3 class="h5">{{$candidats->prenom}} {{$candidats->nom}}</h3><span>{{$candidats->parti}}</span></a>
                <div class="contributions"><a href="" data-toggle="modal" data-target="#myModal">Voir les programmes</a></div>
                <div class="details d-flex">
                  <div class="item"><i class="icon-info"></i><strong>150</strong></div>
                  <div class="item"><i class="fa fa-gg"></i><strong>340</strong></div>
                  <div class="item"><i class="icon-flow-branch"></i><strong>460</strong></div>
                </div>
              </div>
            </div>
          @endforeach
    </section>