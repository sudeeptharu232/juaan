@extends('home')

@section('content')

 <main id="primary" class="site-main">
        <section class="banner">
            <!-- <li class="slides__item"> -->
                {{-- <img src="./assets/img/mount_website.jpg" alt="mount_website" /> --}}
             <img 
              src="{{ asset('storage/'.($about['banner_image'] ?? 'fallback.png')) }}" 
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"

              alt="cigp"
              class="leader-image"
            />
                <div class="slides__item--content">
                    <div class="uk-container">
                        <h1 class="slides-title">{{ $about['banner_title'] ?? ''}}</h1>
                    </div>
                </div>
            <!-- </li> -->
        </section>

        <!-- About Content -->
        <section class="about__content uk-section">
            <div class="uk-container uk-container-small">
                {!! $about['about_content'] ?? ''!!}
                {{-- <h2>CIGP Establishment</h2>
                <div class="contentarea">
                    <p>
                        The Centre for Innovative Governance Practices (CIGP) is a not-for-profit organization established in August 2020. Even if the organization is new, its members are experienced professionals with national and international experience in a wide range of governance and development issues for more than 3 decades.
                    </p>
                    <p>
                        The registration documents related to CIGP are attached as Annex 1: Registration Documents.
                    </p>

                    <h3>
                        Technical Competency
                    </h3>
                    <p>
                        CIGP has strong competency in governance, institution building and public-sector management. Other areas of strength include: federalism, including governance arrangements for all three spheres of government, economic growth and development, and social inclusion. CIGP provides professional services to development agencies, including research, communications and training.
                    </p>

                    <p>
                        Its members bring in significant experience in diverse fields of governance, economy, and management, including capacity building. The proposed trainers for this program have long experience of conducting trainings on various contemporary subjects.
                    </p>

                    <p>
                        CIGP’s is working with institutions in the public sector, civil society, and the private sectors to promote policy and programme implementation by helping implementing agencies to develop capacity, inclusivity, and resilience. CIGP’s agenda for institutional transformation includes specific arrangements to serve the interest of vulnerable communities.
                    </p>

                </div> --}}
            </div>
        </section>
        <!-- About Content -->

        <!-- Services Block -->
        <section class="services__section uk-section">
            <div class="uk-container">
                <div class="main-title-wrap uk-text-center">
                    <h2 class="main-title">Thematic Areas of Professionals Services</h2>
                </div>
                <div class="uk-grid uk-grid-medium uk-flex-center" data-uk-grid data-uk-height-match="target: div > .services__wrapper">
                    @if (!empty($about['services']))
                        @foreach ($about['services'] as $service)
                            
                        <div class="uk-width-1-3@m">
                            <div class="services__wrapper">
                                <img src="{{ ('storage/'.$service['icon'])  }}" alt="">
                                <h3 style="color: #013e58">{{ $service['title'] ?? '' }}</h3>
                            </div>
                        </div>
                        @endforeach
                    @endif
                    
                    {{-- <div class="uk-width-1-3@m">
                        <div class="services__wrapper">
                            <img src="./assets/img/risk.png" alt="">
                            <h3>Public Finance and Financial Management</h3>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="services__wrapper">
                            <img src="./assets/img/resource-allocation.png" alt="">
                            <h3>Human Resource Development</h3>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="services__wrapper">
                            <img src="./assets/img/networking.png" alt="">
                            <h3>Social Sector</h3>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <div class="services__wrapper">
                            <img src="./assets/img/application.png" alt="">
                            <h3>Others</h3>
                        </div>
                    </div> --}}
                </div>
            </div>
        </section>
        <!-- Services Block -->



    </main>
@endsection