@extends('home')
@section('content')
<main id="primary" class="site-main">
        <section class="banner">
            <li class="slides__item">
                <img 
              src="{{ asset('storage/'.($events['banner_image']??'fallback.png')) }}" 
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"

              alt="cigp"
              class="leader-image"
            />
                <div class="slides__item--content">
                    <div class="uk-container">

                        <h1 class="slides-title">{{ $events['banner_title'] ?? ''}}</h1>
                    </div>
                </div>
            </li>
        </section>
        <!-- Event Block -->
        <section class="event__section event__page uk-section">
            <div class="uk-container">
                <div class="main-title-wrap uk-text-center">
                    <h2 class="main-title uk-text-uppercase">{{ $events['heading'] ?? ''}}</h2>
                </div>
                <div class="uk-grid uk-grid-medium" data-uk-grid>
                    @if(!empty($events['events']))
                    @foreach ($events['events'] as $event)
                        
                    <div class="uk-width-1-3@m">
                        <div class="big__event__listing">
                            <div class="project-card">
                                <a href="{{ $event['link'] }}">
                                     <img 
              src="{{ asset('storage/'.$event['image']) }}" 
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"

              alt="cigp"
              class="leader-image"
            />
                                </a>
                                <div class="project-description">
                                    <h3 class="project-title">
                                        <a href="#">
                                            {{ $event['title'] }}
                                        </a>
                                    </h3>
                                    <p>
                                        {{ $event['description'] }}
                                    </p>
                                    <a href="{{ $event['link'] }}" class="anchor-text"> Learn More </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                        
                    @endif
                    {{-- <div class="uk-width-1-3@m">
                        <div class="big__event__listing">
                            <div class="project-card">
                                <a href="#">
                                    <img src="./assets/img/campaign_19.jpg" alt="campaign_19" />
                                </a>
                                <div class="project-description">
                                    <h3 class="project-title">
                                        <a href="#">
                                            Orientation on Improving Adherence To Neonatal Learning
                                        </a>
                                    </h3>
                                    <p>
                                        Effectiveness of Simulation Based Education on midwifery Effectiveness of Simulation Based Education on midwifery Effectiveness of Simulation Based Education on midwifery
                                    </p>
                                    <a href="#" class="anchor-text"> Learn More </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="big__event__listing">
                            <div class="project-card">
                                <a href="#">
                                    <img src="./assets/img/campaign_19.jpg" alt="campaign_19" />
                                </a>
                                <div class="project-description">
                                    <h3 class="project-title">
                                        <a href="#">
                                            Orientation on Improving Adherence To Neonatal Learning
                                        </a>
                                    </h3>
                                    <p>
                                        Effectiveness of Simulation Based Education on midwifery Effectiveness of Simulation Based Education on midwifery Effectiveness of Simulation Based Education on midwifery
                                    </p>
                                    <a href="#" class="anchor-text"> Learn More </a>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
        </section>
        <!-- Event Block -->


        <!-- partners block -->
    </main>
@endsection