<div class="page-content">
    <div class="page-header">
      <div class="container-fluid">
        <h2 class="h5 no-margin-bottom">Dashboard</h2>
      </div>
    </div>
    <section class="no-padding-bottom">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-4">
            <div class="bar-chart block no-margin-bottom">
              <canvas id="barChartExample1"></canvas>
            </div>
            <div class="bar-chart block">
              <canvas id="barChartExample2"></canvas>
            </div>
          </div>
          <div class="col-lg-8">
            <div class="line-cahrt block">
              <canvas id="lineCahrt"></canvas>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="no-padding-bottom">
      <div class="container-fluid">
        <div class="row">
          @foreach ($candidat as  $index => $candidats)
            <div class="col-lg-4">
              <div class="user-block block text-center">
                <div class="avatar"><img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                  <div class="order dashbg-2">{{ $index + 1 }}</div>
                </div><a href="#" class="user-title">
                  <h3 class="h5">{{$candidats->prenom}} {{$candidats->nom}}</h3><span>{{$candidats->parti}}</span></a>
                <div class="contributions"><a href="{{ route('programmeParCandidatA', $candidats->id) }}" data-toggle="modal" data-target="#myModal">Voir les programmes</a></div>
                <div class="details d-flex">
                  <div class="item"><i class="fas fa-thumbs-up"></i><strong>{{ $candidats->getTotalLikes() }}</strong></div>
                  <div class="item"><i class="fas fa-thumbs-down"></i><strong>{{ $candidats->getTotalDislikes() }}</strong></div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
    <section>
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-4">
            <div class="stats-with-chart-2 block">
              <div class="title"><strong class="d-block">Credit Sales</strong><span class="d-block">Lorem ipsum dolor sit</span></div>
              <div class="piechart chart">
                <canvas id="pieChartHome1"></canvas>
                <div class="text"><strong class="d-block">$2.145</strong><span class="d-block">Sales</span></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="stats-with-chart-2 block">
              <div class="title"><strong class="d-block">Channel Sales</strong><span class="d-block">Lorem ipsum dolor sit</span></div>
              <div class="piechart chart">
                <canvas id="pieChartHome2"></canvas>
                <div class="text"><strong class="d-block">$7.784</strong><span class="d-block">Sales</span></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="stats-with-chart-2 block">
              <div class="title"><strong class="d-block">Direct Sales</strong><span class="d-block">Lorem ipsum dolor sit</span></div>
              <div class="piechart chart">
                <canvas id="pieChartHome3"></canvas>
                <div class="text"><strong class="d-block">$4.957</strong><span class="d-block">Sales</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    