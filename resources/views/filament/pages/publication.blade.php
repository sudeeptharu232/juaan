@extends('home')

@section('content')
<main id="primary" class="site-main">
        <section class="banner">
            <li class="slides__item">
                 <img 
              src="{{ asset('storage/'.($publications['banner_image'] ?? 'fallback.png')) }}" 
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"

              alt="cigp"
              class="leader-image"
            />
                <div class="slides__item--content">
                    <div class="uk-container">

                        <h1 class="slides-title">{{ $publications['banner_title'] ?? '' }}</h1>
                    </div>
                </div>
            </li>
        </section>
        <!-- Project Block -->
        <section class="uk-section section-projects">
            <div class="uk-container">
                <div class="main-title-wrap">
                    <div class="uk-flex uk-flex-middle">
                        <div>
                            <h2 class="main-title">{{ $publications['heading'] ?? ''}}</h2>
                        </div>
                    </div>
                </div>
                <div class="uk-grid uk-grid-medium" data-uk-grid>
                    @if(!empty($publications['publications']))
                          @foreach ($publications['publications'] as $publication)
                        
                          <div class="uk-width-1-3@m">
                              <div class="project-card">
                                  <a href="{{$publication['link'] ?? ''}}">
                                      <span class="slug">{{ $publication['slug'] ?? ''}}</span>
                                       <img 
              src="{{ asset('storage/'.$publication['image']) }}" 
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"

              alt="cigp"
              class="leader-image"
            />
                                  </a>
                                  <div class="project-description">
                                      <h3 class="project-title">
                                          <a href="#">
                                              {{$publication['title'] ?? ''}}
                                          </a>
                                      </h3>
                                      <p>
                                          {{$publication['description'] ?? ''}}
                                      </p>
                                      <a href="{{$publication['link'] ?? ''}}" class="anchor-text"> Learn More </a>
                                  </div>
                              </div>
                          </div>
                    @endforeach
                    @endif
              
                    {{-- <div class="uk-width-1-3@m">
                        <div class="project-card">
                            <a href="#">
                                <span class="slug">Current Project</span>
                                <img src="./assets/img/campaign_12.jpg" alt="campaign_19" />
                            </a>
                            <div class="project-description">
                                <h3 class="project-title">
                                    <a href="#">
                                        Simulated Based Education- Operational Research
                                    </a>
                                </h3>
                                <p>
                                    Effectiveness of Simulation Based Education on midwifery
                                    skills among pre-service and in – service trainees from
                                    selected institutes of Nepal
                                </p>
                                <a href="#" class="anchor-text"> Learn More </a>
                            </div>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="project-card">
                            <a href="#">
                                <span class="slug">Past Project</span>
                                <img src="./assets/img/campaign_16.jpg" alt="campaign_19" />
                            </a>
                            <div class="project-description">
                                <h3 class="project-title">
                                    <a href="#">
                                        Scaling up Helping Babies Breathe Quality Improvement
                                    </a>
                                </h3>
                                <p>
                                    Uppsala University and Golden Community is supporting
                                    Ministry of Health and Population Government of Nepal
                                </p>
                                <a href="#" class="anchor-text"> Learn More </a>
                            </div>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="project-card">
                            <a href="#">
                                <span class="slug">Past Project</span>
                                <img src="./assets/img/campaign_19.jpg" alt="campaign_19" />
                            </a>
                            <div class="project-description">
                                <h3 class="project-title">
                                    <a href="#">
                                        Simulated Based Education- Operational Research
                                    </a>
                                </h3>
                                <p>
                                    Effectiveness of Simulation Based Education on midwifery
                                    skills among pre-service and in – service trainees from
                                    selected institutes of Nepal
                                </p>
                                <a href="#" class="anchor-text"> Learn More </a>
                            </div>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="project-card">
                            <a href="#">
                                <span class="slug">Current Project</span>
                                <img src="./assets/img/campaign_12.jpg" alt="campaign_19" />
                            </a>
                            <div class="project-description">
                                <h3 class="project-title">
                                    <a href="#">
                                        Simulated Based Education- Operational Research
                                    </a>
                                </h3>
                                <p>
                                    Effectiveness of Simulation Based Education on midwifery
                                    skills among pre-service and in – service trainees from
                                    selected institutes of Nepal
                                </p>
                                <a href="#" class="anchor-text"> Learn More </a>
                            </div>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="project-card">
                            <a href="#">
                                <span class="slug">Past Project</span>
                                <img src="./assets/img/campaign_16.jpg" alt="campaign_19" />
                            </a>
                            <div class="project-description">
                                <h3 class="project-title">
                                    <a href="#">
                                        Scaling up Helping Babies Breathe Quality Improvement
                                    </a>
                                </h3>
                                <p>
                                    Uppsala University and Golden Community is supporting
                                    Ministry of Health and Population Government of Nepal
                                </p>
                                <a href="#" class="anchor-text"> Learn More </a>
                            </div>
                        </div>
                    </div> --}}
                </div>

            </div>
        </section>
        <!-- Project Block -->




        <!-- partners block -->
    </main>
@endsection