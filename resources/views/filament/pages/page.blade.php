@extends('home')
@section( 'content')
<!-- Hero Section -->

<main id="primary" class="site-main">
  <section class="banner">
    <div class="flexslider">
      <ul class="slides">
        @php
        // dd($homepage_banners);
        @endphp
        @if(!empty($homepage_banners))
        @foreach ($homepage_banners as $banner)
        <li class="slides__item">

          <img src="{{ asset('/storage/'.$banner['image']) }}" alt="mount_website"
            style="width: 100%; height: 500px; object-fit: cover;" />



          <div class="slides__item--content">
            <div class="uk-container">

              <h3 class="slides-title">{{ $banner['title'] }}</h3>
            </div>
          </div>
        </li>
        @endforeach
        @endif

      </ul>
    </div>


    <!-- Stat Block -->
  </section>

  <!-- About Block -->
  <section class="section-about uk-section uk-animation-fade uk-animation-fast">
    <div class="uk-container uk-position-relative">
      <div class="uk-grid uk-grid-large" uk-grid>
        <div class="uk-width-1-2@m">
          <div class="about-title-container"
            style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%; text-align: center; margin-top: 30px;">
            <h1 class="about-title">
             {{ $about['about_title'] ?? '' }}
            </h1>
            <p>
              {{$about['about_description'] ?? ''}}
            </p>
            <a href="{{$about['about_link'] ?? ''}}" class="anchor-text"> Learn More </a>
          </div>
        </div>
        <div class="uk-width-1-2@m">
          <div class="about-img uk-position-relative">
             <img src="{{ asset('storage/'.$about['about_image']) }}"
                  onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                  class="leader-image" />
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- About Block -->

  <!-- Services Block -->
  <section class="services__section uk-section">
    <div class="uk-container">
      <div class="main-title-wrap uk-text-center">
        <h2 class="main-title">Thematic Areas of Professionals Services</h2>
      </div>

  
<div class="uk-grid uk-grid-medium uk-flex-center" data-uk-grid
  data-uk-height-match="target: div > .services__wrapper">
  @if(!empty($about['services']))
@foreach ($about['services'] as $service)
  <div class="uk-width-1-3@m">
    <div class="services__wrapper">
      <a href="{{ $service['link'] ?? ''}}">

        <div class="service__img">
          <img src="{{ asset('storage/'.$service['image']) }}"
                  onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                  class="leader-image" />
        </div>
        <div class="services__content">
          <h3>{{ $service['title'] ?? ''}}</h3>
          <p>
            {{$service['description'] ?? ''}}
          </p>
          <span class="anchor-text">Learn more</span>
        </div>
      </a>
    </div>
  </div>
@endforeach
        @endif
        {{-- <div class="uk-width-1-3@m">
          <div class="services__wrapper">
            <a href="#">

              <div class="service__img">
                <img src="./assets/img/finance.jpg" alt="">
              </div>
              <div class="services__content">
                <h3>Public Finance and Financial Management</h3>
                <p>
                  Efficient public finance ensures sustainable economic growth by optimizing resource allocation and
                  fiscal policies.
                  Transparent budgeting, responsible expenditure, and strategic financial planning.
                </p>
                <span class="anchor-text">Learn more</span>
              </div>
            </a>
          </div>
        </div> --}}
        {{-- <div class="uk-width-1-3@m">
          <div class="services__wrapper">
            <a href="#">

              <div class="service__img">
                <img src="./assets/img/human resource.jpeg" alt="">
              </div>
              <div class="services__content">
                <h3>Human Resource Development</h3>
                <p>
                  Human resource development enhances skills, knowledge, and productivity, fostering a dynamic and
                  competitive workforce.
                  Through training, education, and leadership initiatives, organizations empower individuals for growth.
                </p>
                <span class="anchor-text">Learn more</span>
              </div>
            </a>
          </div>
        </div> --}}
        {{-- <div class="uk-width-1-3@m">
          <div class="services__wrapper">
            <a href="#">

              <div class="service__img">
                <img src="./assets/img/socail sector.jpeg" alt="">
              </div>
              <div class="services__content">
                <h3>Social Sector</h3>
                <p>
                  The social sector plays a vital role in community well-being through education, healthcare, and social
                  services.
                  Strengthening policies, fostering inclusivity, and ensuring resource accessibility drive sustainable
                  impact.
                </p>
                <span class="anchor-text">Learn more</span>
              </div>
            </a>
          </div>
        </div> --}}
        {{-- <div class="uk-width-1-3@m">
          <div class="services__wrapper">
            <a href="#">

              <div class="service__img">
                <img src="./assets/img/service-5.jpg" alt="">
              </div>
              <div class="services__content">
                <h3>Others</h3>
                <p>
                  Various sectors contribute to societal progress through innovation, policy development, and strategic
                  initiatives.
                  Effective governance, resource management, and collaboration drive sustainable growth.
                </p>
                <span class="anchor-text">Learn more</span>
              </div>
            </a>
          </div>
        </div> --}}
      </div>
    </div>
  </section>
  <!-- Services Block -->

  <!-- Project Block -->
  <section class="uk-section section-projects">
    <div class="uk-container">
      <div class="main-title-wrap uk-text-center">
        <h2 class="main-title">Projects and Research</h2>

        <ul class="project__tabs" uk-switcher="connect: .project__container">
          <li><a href="#">Governance</a></li>
          <li><a href="#">Public Finance and Financial Management</a></li>
          <li><a href="#">Human Resource Development</a></li>
          <li><a href="#">Social Sector</a></li>
          <li><a href="#">Others</a></li>
        </ul>
      </div>
      <div class="uk-switcher project__container">
        <div>
          <div class="uk-grid uk-grid-medium" data-uk-grid>
            @if(!empty($publications['publications']))
            @foreach ($publlications['publications'] as $publications)
              
            <div class="uk-width-1-3@m">
              <div class="project-card">
                <a href="#">
                  <span class="slug">Past Project</span>
                  <img src="{{ asset('storage/'.$publications['image']) }}"
                  onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                  class="leader-image" />
                </a>
                <div class="project-description">
                  <h3 class="project-title">
                    <a href="#">
                      {{ $publications['title']?? '' }}
                    </a>
                  </h3>
                  <p>
                   {{$publications['description'] ?? ''}}
                  </p>
                  <a href="{{ $publications['link']?? '' }}" class="anchor-text"> Learn More </a>
                </div>
              </div>
            </div>
            @endforeach
              
            @endif
            {{-- <div class="uk-width-1-3@m">
              <div class="project-card">
                <a href="#">
                  <span class="slug">Current Project</span>
                  <img src="./assets/img/Rounak simulation2.jpg" alt="campaign_19" />
                </a>
                <div class="project-description">
                  <h3 class="project-title">
                    <a href="#">
                      Simulated Based Education- Operational...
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
            </div> --}}
            {{-- <div class="uk-width-1-3@m">
              <div class="project-card">
                <a href="#">
                  <span class="slug">Past Project</span>
                  <img src="./assets/img/campaign_16.jpg" alt="campaign_19" />
                </a>
                <div class="project-description">
                  <h3 class="project-title">
                    <a href="#">
                      Scaling up Helping Babies Breathe...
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
          <div class="load-more uk-text-center">
            <a href="#" class="btn btn-primary"> View All </a>
          </div>
        </div>
        <div>
          <div class="uk-grid uk-grid-medium" data-uk-grid>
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
            </div>
          </div>
          <div class="load-more uk-text-center">
            <a href="#" class="btn btn-primary"> View All </a>
          </div>
        </div>
        <div>
          <div class="uk-grid uk-grid-medium" data-uk-grid>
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
            </div>
          </div>
          <div class="load-more uk-text-center">
            <a href="#" class="btn btn-primary"> View All </a>
          </div>
        </div>
        <div>
          <div class="uk-grid uk-grid-medium" data-uk-grid>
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
            </div>
          </div>
          <div class="load-more uk-text-center">
            <a href="#" class="btn btn-primary"> View All </a>
          </div>
        </div>
        <div>
          <div class="uk-grid uk-grid-medium" data-uk-grid>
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
            </div>
          </div>
          <div class="load-more uk-text-center">
            <a href="#" class="btn btn-primary"> View All </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Project Block -->

  <!-- Event Block -->
  <section class="event__section uk-section">
    <div class="uk-container">
      <div class="main-title-wrap uk-text-center">
        <h2 class="main-title">Workshops & Events</h2>
      </div>
      <div class="uk-grid uk-grid-medium" data-uk-grid>
        <div class="uk-width-3-5@m">
          <div class="big__event__listing">
            <span class="event__type">Upcomming Events</span>

            @php
            // dd($upcoming);
            if(!empty($upcoming)){
            $latestUpcoming = $upcoming->first();
            // dd($latestUpcoming);

            $remainingUpcoming = $upcoming->skip(1);
            }
            // dd($remainingUpcoming);
            @endphp
            @if($latestUpcoming)

            <div class="project-card">
              <a href="{{$latestUpcoming['link']}}">
                <img src="{{ asset('storage/'.$latestUpcoming['image']) }}"
                  onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                  class="leader-image" />
              </a>
              <div class="project-description">
                <h3 class="project-title">
                  <a href="#">
                    {{$latestUpcoming['title']}}
                  </a>
                </h3>
                <p>
                  {{$latestUpcoming['description']}}

                </p>
                <a href="{{$latestUpcoming['link']}}" class="anchor-text"> Learn More </a>
              </div>
            </div>
            @endif

            <div class="uk-grid uk-grid-medium uk-margin-top" data-uk-grid>
              @if(!empty($remainingUpcoming))
              @foreach ($remainingUpcoming as $event)

              <div class="uk-width-1-2@m">
                <div class="small__project__card">
                  <div class="project__img hover__img"> <a href="#">
                      <img src="{{ asset('storage/'.$event['image']) }}"
                        onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                        class="leader-image" />
                    </a></div>
                  <div class="project__content">
                    <div class="project-description">
                      <h3 class="project-title"> <a href="#">{{ $event['title'] }} </a></h3>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach


              @endif
              {{-- <div class="uk-width-1-2@m">
                <div class="small__project__card">
                  <div class="project__img hover__img"> <a href="#"> <img
                        src="https://www.goldencommunity.org.np/wp-content/uploads/2024/09/Process-9.jpg" alt=""
                        title=""> </a></div>
                  <div class="project__content">
                    <div class="project-description">
                      <h3 class="project-title"> <a href="#"> Research Project on Children with Disabilities and Their
                          Caregivers</a></h3>
                    </div>
                  </div>
                </div>
              </div> --}}
            </div>
          </div>
        </div>

        <div class="uk-width-2-5@m">
          <span class="event__type">Past Events</span>
          @if(!empty($past))

          @foreach ($past as $past)

          <div class="event__listing">
            <div class="small__project__card">
              <div class="project__img hover__img"> <a href="{{  $past['link']?? '' }}">
                  <img src="{{ asset('storage/'.$past['image']) }}"
                    onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                    class="leader-image" />
                </a></div>
              <div class="project__content">
                <div class="project-description">
                  <h3 class="project-title"> <a href="{{  $past['link']?? '' }}">{{ $past['title'] ?? ''}} </a></h3>
                </div>
              </div>
            </div>
            @endforeach
            @endif

            {{-- <div class="small__project__card">
              <div class="project__img hover__img"> <a href="#"> <img
                    src="https://www.goldencommunity.org.np/wp-content/uploads/2024/09/Process-9.jpg" alt="" title="">
                </a></div>
              <div class="project__content">
                <div class="project-description">
                  <h3 class="project-title"> <a href="#">Orientation to Stakeholders of Kaski District...</a></h3>
                </div>
              </div>
            </div>
            <div class="small__project__card">
              <div class="project__img hover__img"> <a href="#"> <img
                    src="https://www.goldencommunity.org.np/wp-content/uploads/2024/09/Process-9.jpg" alt="" title="">
                </a></div>
              <div class="project__content">
                <div class="project-description">
                  <h3 class="project-title"> <a href="#">Orientation to Stakeholders of Kaski District...</a></h3>
                </div>
              </div>
            </div>
            <div class="small__project__card">
              <div class="project__img hover__img"> <a href="#"> <img
                    src="https://www.goldencommunity.org.np/wp-content/uploads/2024/09/Process-9.jpg" alt="" title="">
                </a></div>
              <div class="project__content">
                <div class="project-description">
                  <h3 class="project-title"> <a href="#">Orientation to Stakeholders of Kaski District...</a></h3>
                </div>
              </div>
            </div> --}}
          </div>
        </div>
      </div>
  </section>
  <!-- Event Block -->

  <section class="events--block fx-slider uk-section uk-background-muted">
    <div class="uk-container">
      <div class="main-title-wrap uk-text-center">
        <h2 class="main-title">{{ $news['hero_title'] ?? ''}}</h2>
      </div>
      <div class="flexslider">
        <ul class="slides">
          @if(!empty($news['articles']))
          @foreach ($news['articles'] as $news)

          <li>
            <div class="project-card">
              <a href="#">
                <span class="slug">{{ \Carbon\Carbon::parse($news['date'])->format('d M, Y') }}</span>
                <img src="{{ asset('storage/'.$news['image']) }}"
                  onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                  class="leader-image" />
              </a>
              <div class="project-description">
                <h3 class="project-title">
                  <a href="{{ $news['read_more_link'] ?? ''}}">
                    {{ $news['title'] ?? ''}}
                  </a>
                </h3>
                <p>
                  {{ $news['excerpt'] ?? ''}}
                </p>
                <a href="{{ $news['read_more_link'] ?? ''}}" class="anchor-text"> Learn More </a>
              </div>
            </div>
          </li>
          @endforeach

          @endif
          {{-- <li>
            <div class="project-card">
              <a href="#">
                <span class="slug">07 Sep,22</span>
                <img src="./assets/img/Rounak Tag.jpg" alt="campaign_19" />
              </a>
              <div class="project-description">
                <h3 class="project-title">
                  <a href="#"> TAG Meetings </a>
                </h3>
                <p>
                  The effectiveness of collaborative TAG meetings in improving midwifery skills among pre-service and
                  in-service trainees is crucial for enhancing maternal and neonatal care.
                  By integrating evidence-based practices and fostering continuous professional development,
                </p>
                <a href="#" class="anchor-text"> Learn More </a>
              </div>
            </div>
          </li>
          <li>
            <div class="project-card">
              <a href="#">
                <span class="slug">07 Sep,22</span>
                <img src="./assets/img/Roaunak Helping babies.jpg" alt="campaign_19" />
              </a>
              <div class="project-description">
                <h3 class="project-title">
                  <a href="#">
                    Hospital Level Refresher Training on...
                  </a>
                </h3>
                <p>
                  The effectiveness of simulation-based education in improving midwifery skills among both pre-service
                  and in-service trainees from selected institutes in Nepal is critical for enhancing the quality of
                  maternal and neonatal care.
                </p>
                <a href="#" class="anchor-text"> Learn More </a>
              </div>
            </div>
          </li>
          <li>
            <div class="project-card">
              <a href="#">
                <span class="slug">07 Sep,22</span>
                <img src="./assets/img/Rounak Education.jpg" alt="campaign_19" />
              </a>
              <div class="project-description">
                <h3 class="project-title">
                  <a href="#">
                    Simulated Based Education- Operational...
                  </a>
                </h3>
                <p>
                  The effectiveness of simulation-based education in advancing midwifery skills among pre-service and
                  in-service trainees from selected institutes in Nepal plays a pivotal role in improving maternal and
                  neonatal healthcare.
                </p>
                <a href="#" class="anchor-text"> Learn More </a>
              </div>
            </div>
          </li> --}}
        </ul>
      </div>
      <div class="load-more">
        <a href="#" class="btn btn-primary"> View All Events </a>
      </div>
    </div>
  </section>
  <!-- Events Block -->



</main>

@endsection