@php
    use App\Models\PotentialCategory;
    use App\Models\Potential;
@endphp
<!-- header area -->
<header class="header">
    <!-- header top -->
    <div class="header-top">
        <div class="container">
            <div class="header-top-wrap">
                <div class="header-top-left">
                    <div class="header-top-social">
                        <span>Ikuti Kami: </span>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="header-top-right">
                    <div class="header-top-contact">
                        <ul>
                            <li>
                                <a href="#"><i class="far fa-location-dot"></i> Desa Hutauruk, Kec. Sipoholon, Kab. Tapanuli Utara</a>
                            </li>
                            <li> 
                                <a href="mailto:info@example.com"><i class="far fa-envelopes"></i> info@hutauruk.desa.id</a>
                            </li>
                            <li>
                                <a href="tel:+21236547898"><i class="far fa-phone-volume"></i> +62 878-6730-6921</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main-navigation">
        <nav class="navbar navbar-expand-lg">
            <div class="container position-relative">
                <a class="navbar-brand" href="{{route('index')}}">
                    <img src="{{ URL::asset('/images/logo/logo_desa.png') }}" alt="logo">
                </a>
                <div class="mobile-menu-right">
                    <div class="search-btn">
                        <button type="button" class="nav-right-link search-box-outer"><i
                                class="far fa-search"></i></button>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#main_nav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-mobile-icon"><i class="far fa-bars"></i></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="main_nav">
                    <ul class="navbar-nav">

                        <li class="nav-item"><a class="nav-link active" href="{{route('index')}}">Home</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Profil</a>
                            <ul class="dropdown-menu fade-down">
                                @php
                                    $profile = DB::table('front_profiles')->orderBy('id', 'asc')->get();
                                @endphp
                                @foreach ($profile as $value)
                                    <li><a class="dropdown-item" href="{{route('frontend.profile.view',['id'=>$value->id])}}">{{$value->title}}</a></li>

                                @endforeach

                                <li><a class="dropdown-item" href="{{route('frontend.struktur-organisasi.view',['structural_type'=>1])}}">Struktur Pemerintahan Desa</a></li>

                            </ul>
                        </li>

                        <li class="nav-item"><a class="nav-link active" href="{{route('frontend.apbd-desa.index')}}">APBDesa</a></li>
                        <li class="nav-item"><a class="nav-link active" href="{{route('frontend.demografi-desa.index')}}">Demografi</a></li>



                        <li class="nav-item"><a class="nav-link active" href="{{route('frontend.potential.index')}}">Potensi</a></li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">PKK</a>
                            <ul class="dropdown-menu fade-down">
                                <li><a class="dropdown-item" href="{{route('frontend.struktur-organisasi.view',['structural_type'=>2])}}">Struktur Organisasi</a></li>
                                {{-- <li><a class="dropdown-item" href="#">Kegiatan PKK</a></li> --}}
                                <li><a class="dropdown-item" href="{{route('frontend.dasawisma.rekapitulasi')}}">Rekapitulasi Data</a></li>

                            </ul>
                        </li>

                        <li class="nav-item"><a class="nav-link active" href="{{route('frontend.news.index')}}">Berita</a></li>
                        {{-- <li class="nav-item"><a class="nav-link active" href="#">Organisasi</a></li> --}}
                        {{-- <li class="nav-item"><a class="nav-link active" href="{{route('frontend.layanan.index')}}">Layanan</a></li> --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Arsip</a>
                            <ul class="dropdown-menu fade-down">
                                <li><a class="dropdown-item" href="{{route('frontend.index-surat',['letter_type'=>'SURAT MASUK'])}}">Surat Masuk</a></li>
                                <li><a class="dropdown-item" href="{{route('frontend.index-surat',['letter_type'=>'SURAT KELUAR'])}}">Surat Keluar</a></li>


                            </ul>
                        </li>



                        {{-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Alumni</a>
                            <ul class="dropdown-menu fade-down">
                                <li><a class="dropdown-item" href="#">Cerita Alumni</a></li>
                                <li><a class="dropdown-item" href="#">Sumbangan Alumni</a></li>

                            </ul>
                        </li> --}}

                        {{-- <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li> --}}
                    </ul>
                    <div class="nav-right">
                        {{-- <div class="search-btn">
                            <button type="button" class="nav-right-link search-box-outer"><i
                                    class="far fa-search"></i></button>
                        </div> --}}
                        <div class="nav-right-btn mt-2">
                            <a href="{{route('login')}}" class="theme-btn"><span
                                    class="fal fa-user"></span>Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>
<!-- header area end -->
