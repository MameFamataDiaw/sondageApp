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
        <div class="col-lg-6">
          <div class="block">
            <div class="title"><strong class="d-block">Ajouter un un programme</strong></div>
            <div class="block-body">
              <form class="form-horizontal" action="{{url('ajouterProgramme')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label" for="secteur_id">Selectionnez le secteur existant ou creez-en un nouveau</label>
                  <div class="col-sm-9">
                    <select name="secteur_id" class="form-control mb-3">
                      @foreach ($secteur as $secteurs)
                          <option value="{{ $secteurs->id }}">{{ $secteurs->nom }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <!-- OU -->
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label" for="nouveau_secteur">Nouveau secteur</label>
                  <div class="col-sm-9">
                    <input id="" type="text" name="nouveau_secteur" placeholder="" class="form-control form-control-success">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label">Titre</label>
                  <div class="col-sm-9">
                    <input id="" type="text" name="titre" placeholder="" class="form-control form-control-success">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label">Contenu</label>
                  <div class="col-sm-9">
                    <textarea name="contenu" id="" cols="30" rows="10" class="form-control form-control-success"></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 form-control-label" for="candidat_id">Sélectionnez le candidat</label>
                  <div class="col-sm-9">
                      <select name="candidat_id" class="form-control mb-3">
                          @foreach ($candidat as $candidats)
                              <option value="{{ $candidats->id }}">{{ $candidats->nom }}</option>
                          @endforeach
                      </select>
                  </div>
              </div>
                <div class="form-group row">
                  <div class="col-sm-9 offset-sm-3">
                    <input type="submit" value="Enregistrer" class="btn btn-primary">
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
        @include('admin.footer')
  </body>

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
</html>