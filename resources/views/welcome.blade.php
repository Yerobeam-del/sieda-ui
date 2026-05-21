@extends('layouts.frontend.main', ['activePage' => 'index', 'titlePage' => __('Home')])
@section('title','Home')

@section('content')
    <!-- hero slider -->
        <div class="hero-section">
            <div class="hero-slider owl-carousel owl-theme">
                @foreach ($slider as $value)
                    <div class="hero-single" style="background: url({{asset(Storage::url($value->image))}})">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-md-12 col-lg-7">
                                    <div class="hero-content">
                                        {{-- <h6 class="hero-sub-title" data-animation="fadeInDown" data-delay=".25s">
                                            <i class="far fa-book-open-reader"></i>Welcome To Eduka!
                                        </h6> --}}
                                        <h1 class="hero-title" data-animation="fadeInRight" data-delay=".50s">
                                            {{$value->title}}
                                        </h1>
                                        <p data-animation="fadeInLeft" data-delay=".75s" style="font-size: 20pt">
                                            {{$value->sub_title}}
                                        </p>
                                        <div class="hero-btn" data-animation="fadeInUp" data-delay="1s">
                                            <a href="#" class="theme-btn">Jelajahi Desa Kami<i
                                                    class="fas fa-arrow-right-long"></i></a>
                                            {{-- <a href="contact.html" class="theme-btn theme-btn2">Learn More<i
                                                    class="fas fa-arrow-right-long"></i></a> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach



            </div>
        </div>
        <!-- hero slider end -->

        <!-- profil-area -->
        <div class="course-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <h3 class="site-title">Profil</h3>

                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($profile as $value)
                        <div class="col-lg-6">
                            <div class="course-item wow fadeInUp" data-wow-delay=".25s">
                                <div class="course-img">
                                    <span class="course-tag"><i class="far fa-bookmark"></i> {{$value->title}}</span>
                                    <img src="{{asset(Storage::url($value->image))}}" alt="">
                                    <a href="{{route('frontend.profile.view',['id'=>$value->id])}}" class="btn"><i class="far fa-link"></i></a>
                                </div>
                                <div class="course-content">
                                    <div class="course-meta">
                                        <h4 class="course-meta-left course-title"><i class="far fa-home"></i>
                                        <a href="{{route('frontend.profile.view',['id'=>$value->id])}}">{{$value->title}}</a></h4>

                                    </div>

                                    <p class="course-text">
                                        @php echo Illuminate\Support\Str::words($value->description, 50, '...') @endphp
                                       <a href="{{route('frontend.profile.view',['id'=>$value->id])}}" class="btn btn-outline-success">Lihat Selengkapnya</a>
                                    </p>
                                    <div class="course-bottom">

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                    {{-- <div class="col-lg-6">
                        <div class="course-item wow fadeInUp" data-wow-delay=".25s">
                            <div class="course-img">
                                <span class="course-tag"><i class="far fa-bookmark"></i> Letak Geografis</span>
                                <img src="{{ asset('images/sliders/sliders3.jpg') }}" alt="">
                                <a href="course-single.html" class="btn"><i class="far fa-link"></i></a>
                            </div>
                            <div class="course-content">
                                <div class="course-meta">
                                    <h4 class="course-meta-left course-title"><i class="far fa-home"></i>
                                    <a href="{{route('frontend.profile.view',['id'=>1])}}">Letak Geografis</a></h4>

                                </div>

                                <p class="course-text">
                                    Desa Hutauruk terletak strategis di dataran tinggi Kabupaten Tapanuli Utara dengan iklim yang sejuk dan tanah yang subur mendukung sektor pertanian sebagai tulang punggung ekonomi desa.
                                    <a href="{{route('frontend.profile.view',['id'=>2])}}" class="btn btn-outline-success">Lihat Selengkapnya</a>
                                </p>
                                <div class="course-bottom">

                                </div>
                            </div>
                        </div>
                    </div> --}}

                </div>
            </div>
        </div>
        <!-- end profil-area -->

        <!-- apbd-area -->
        <div class="course-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <h3 class="site-title">APBD Desa {{$config->year}}</h3>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">
                                @foreach ($apbd as $value)
                                    @if ($value->id <= 3)
                                        <div class="col-lg-4">
                                            <div class="choose-item">
                                                <div class="choose-item-icon">
                                                    <img src="https://cdn-icons-png.flaticon.com/512/5461/5461648.png" alt="">
                                                </div>
                                                <div class="choose-item-info">
                                                    <h4>{{$value->name}}</h4>
                                                    <h3>Rp. {{number_format($value->value, 2)}}</h3>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-lg-4">
                                            <div class="choose-item">
                                                <div class="choose-item-icon2">
                                                    <img src="https://cdn-icons-png.flaticon.com/512/5501/5501371.png" alt="">
                                                </div>
                                                <div class="choose-item-info">
                                                    <h4>{{$value->name}}</h4>
                                                    <h3>Rp. {{number_format($value->value, 2)}}</h3>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach



                            </div>



                        </div>
                    </div>
                    <p align="right">
                        <a href="{{route('frontend.apbd-desa.index')}}" class="theme3-btn btn btn-sm mt-30">Lihat Selengkapnya<i class="fas fa-arrow-right-long"></i></a>
                    </p>


                </div>
                <hr>
            </div>
        </div>
        <!-- end apbd-area -->

        <!-- demografi area -->
        <div class="testimonial-area ts-bg pt-50 pb-80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">

                            <h2 class="site-title text-white">Demografi Desa</h2>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        @php
                            use App\Models\SettingDesa;
                            $total_penduduk = SettingDesa::where('key', '=', 'total_penduduk')->first();
                            $jumlah_kk_laki_laki = SettingDesa::where('key', '=', 'jumlah_kk_laki_laki')->first();
                            $jumlah_kk_perempuan = SettingDesa::where('key', '=', 'jumlah_kk_perempuan')->first();
                            $total_jiwa = SettingDesa::where('key', '=', 'total_jiwa')->first();
                            $jumlah_jiwa_laki_laki = SettingDesa::where('key', '=', 'jumlah_jiwa_laki_laki')->first();
                            $jumlah_jiwa_perempuan = SettingDesa::where('key', '=', 'jumlah_jiwa_perempuan')->first();
                            $jumlah_kk_dusun_1 = SettingDesa::where('key', '=', 'jumlah_kk_dusun_1')->first();
                            $jumlah_kk_dusun_2 = SettingDesa::where('key', '=', 'jumlah_kk_dusun_2')->first();
                            $jumlah_kk_dusun_3 = SettingDesa::where('key', '=', 'jumlah_kk_dusun_3')->first();
                        @endphp
                        <div class="course-item wow fadeInUp" data-wow-delay=".25s">
                            <div class="course-content">
                                <div class="course-meta">
                                    <table class="table">
                                        <tr>
                                            <th>{{ $total_penduduk->title }}</th>
                                            <th>:</th>
                                            <th>{{ $total_penduduk->value }}</th>
                                        </tr>
                                        <tr>
                                            <th>{{ $jumlah_kk_laki_laki->title }}</th>
                                            <th>:</th>
                                            <th>{{ $jumlah_kk_laki_laki->value }}</th>
                                        </tr>

                                        <tr>
                                            <th>{{ $jumlah_kk_perempuan->title }}</th>
                                            <th>:</th>
                                            <th>{{ $jumlah_kk_perempuan->value }}</th>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6 mx-auto">
                        <div class="course-item wow fadeInUp" data-wow-delay=".25s">
                            <div class="course-content">
                                <div class="course-meta">
                                    <table class="table">
                                        <tr>
                                            <th>{{ $jumlah_jiwa_laki_laki->title }}</th>
                                            <th>:</th>
                                            <th>{{ $jumlah_jiwa_laki_laki->value }}</th>
                                        </tr>
                                        <tr>
                                            <th>{{ $jumlah_jiwa_perempuan->title }}</th>
                                            <th>:</th>
                                            <th>{{ $jumlah_jiwa_perempuan->value }}</th>
                                        </tr>

                                        <tr>
                                            <th>{{ $total_jiwa->title }}</th>
                                            <th>:</th>
                                            <th>{{ $total_jiwa->value }}</th>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p align="right">
                    <a href="{{route('frontend.demografi-desa.index')}}" class="theme3-btn btn btn-sm mt-30">Lihat Selengkapnya<i class="fas fa-arrow-right-long"></i></a>
                </p>

            </div>
        </div>
        <!-- demografi area end -->

        <!-- Potensi -->
        <div class="blog-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <h2 class="site-title"><span>Potensi Desa</span></h2>

                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($potensi as $value)
                        <div class="col-lg-4">
                            <div class="portfolio-item">
                                <div class="portfolio-img">
                                    <img src="{{asset(Storage::url($value->image))}}" alt="">
                                </div>
                                <div class="portfolio-content">
                                    <div class="portfolio-info">
                                        <div class="portfolio-title-info">
                                            <h5 class="portfolio-subtitle"><span>//</span> {{$value->kategori}}</h5>
                                            <a href="{{route('frontend.potential.view',['id'=>$value->id])}}">
                                                <h4 class="portfolio-title">{{$value->title}}</h4>
                                            </a>
                                        </div>
                                        <a href="{{route('frontend.potential.view',['id'=>$value->id])}}" class="portfolio-btn"><i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
                <center>
                    <a href="{{route('frontend.potential.index')}}" class="theme3-btn btn btn-sm mt-30">Lihat Selengkapnya<i class="fas fa-arrow-right-long"></i></a>
                </center>
                <br><br>
            </div>
        </div>
        <!-- Potensi end -->

        <!-- dasawisma area -->
        <div class="testimonial-area ts-bg pt-50 pb-80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <div class="site-heading text-center">

                            <h2 class="site-title text-white">Dasawisma PKK</h2>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        @if ($data_pokja_satu->isEmpty())
                            <div class="alert alert-warning">
                                Data Pokja Satu untuk tahun {{ $config->year }} belum tersedia.
                            </div>
                        @else
                        <div class="blog-item wow fadeInUp" style="overflow-x:auto; border:1px solid #ddd;">

                            <table class="table table-bordered" style="width: 100%; text-align: center;">
                                <thead style="background-color: #1DABF5;">
                                    <tr style="background-color: #1DABF5;">
                                        <th style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="3">NO</th>
                                        <th style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="3">NAMA DUSUN</th>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="3">JUMLAH KELOMPOK</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="2">JUMLAH</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="2">JUMLAH JIWA</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="6">JUMLAH KADER</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="4">JUMLAH TENAGA SEKRETARIAT</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="3">KET.</td>

                                    </tr>
                                    <tr>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="2">PKK RW</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="2">PKK RT</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="2">DASA <br>WISMA</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="2">KRT</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="2">KK</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="2">L</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" rowspan="2">P</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="2">ANGGOTA<br>TP.PKK</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="2">UMUM</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="2">KHUSUS</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="2">HONORER</td>
                                        <td style="font-weight: bold; text-align: center; vertical-align:middle; background-color: #1DABF5;" colspan="2">BANTUAN</td>
                                    </tr>
                                    <tr style="vertical-align:middle;">
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">L</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">P</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">L</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">P</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">L</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">P</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">L</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">P</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">L</td>
                                        <td style="font-weight: bold; text-align: center; background-color: #1DABF5;">P</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="text-align: center;">1</td>
                                        <td style="text-align: center;">2</td>
                                        <td style="text-align: center;">3</td>
                                        <td style="text-align: center;">4</td>
                                        <td style="text-align: center;">5</td>
                                        <td style="text-align: center;">6</td>
                                        <td style="text-align: center;">7</td>
                                        <td style="text-align: center;">8</td>
                                        <td style="text-align: center;">9</td>
                                        <td style="text-align: center;">10</td>
                                        <td style="text-align: center;">11</td>
                                        <td style="text-align: center;">12</td>
                                        <td style="text-align: center;">13</td>
                                        <td style="text-align: center;">14</td>
                                        <td style="text-align: center;">15</td>
                                        <td style="text-align: center;">16</td>
                                        <td style="text-align: center;">17</td>
                                        <td style="text-align: center;">18</td>
                                        <td style="text-align: center;">19</td>
                                        <td style="text-align: center;">20</td>

                                    </tr>
                                    @php
                                        $no = 1;
                                        $array_sum = [];
                                        $array_sum['jumlah_pkk_rw'] = 0;
                                        $array_sum['jumlah_pkk_rt'] = 0;
                                        $array_sum['jumlah_dasawisma'] = 0;
                                        $array_sum['jumlah_krt'] = 0;
                                        $array_sum['jumlah_kk'] = 0;
                                        $array_sum['jumlah_laki_laki'] = 0;
                                        $array_sum['jumlah_perempuan'] = 0;
                                        $array_sum['jumlah_kader_anggota_laki_laki'] = 0;
                                        $array_sum['jumlah_kader_anggota_perempuan'] = 0;
                                        $array_sum['jumlah_kader_umum_laki_laki'] = 0;
                                        $array_sum['jumlah_kader_umum_perempuan'] = 0;
                                        $array_sum['jumlah_kader_khusus_laki_laki'] = 0;
                                        $array_sum['jumlah_kader_khusus_perempuan'] = 0;
                                        $array_sum['jumlah_tenaga_honorer_laki_laki'] = 0;
                                        $array_sum['jumlah_tenaga_honorer_perempuan'] = 0;
                                        $array_sum['jumlah_tenaga_bantuan_laki_laki'] = 0;
                                        $array_sum['jumlah_tenaga_bantuan_perempuan'] = 0;

                                    @endphp
                                    @foreach ($data_pokja_satu as $value)
                                        @php
                                            $array_sum['jumlah_pkk_rw'] = $array_sum['jumlah_pkk_rw'] + $value->jumlah_pkk_rw;
                                            $array_sum['jumlah_pkk_rt'] = $array_sum['jumlah_pkk_rt'] + $value->jumlah_pkk_rt;
                                            $array_sum['jumlah_dasawisma'] = $array_sum['jumlah_dasawisma'] + $value->jumlah_dasawisma;
                                            $array_sum['jumlah_krt'] = $array_sum['jumlah_krt'] + $value->jumlah_krt;
                                            $array_sum['jumlah_kk'] = $array_sum['jumlah_kk'] + $value->jumlah_kk;
                                            $array_sum['jumlah_laki_laki'] = $array_sum['jumlah_laki_laki'] + $value->jumlah_laki_laki;
                                            $array_sum['jumlah_perempuan'] = $array_sum['jumlah_perempuan'] + $value->jumlah_perempuan;
                                            $array_sum['jumlah_kader_anggota_laki_laki'] = $array_sum['jumlah_kader_anggota_laki_laki'] + $value->jumlah_kader_anggota_laki_laki;
                                            $array_sum['jumlah_kader_anggota_perempuan'] = $array_sum['jumlah_kader_anggota_perempuan'] + $value->jumlah_kader_anggota_perempuan;
                                            $array_sum['jumlah_kader_umum_laki_laki'] = $array_sum['jumlah_kader_umum_laki_laki'] + $value->jumlah_kader_umum_laki_laki;
                                            $array_sum['jumlah_kader_umum_perempuan'] = $array_sum['jumlah_kader_umum_perempuan'] + $value->jumlah_kader_umum_perempuan;
                                            $array_sum['jumlah_kader_khusus_laki_laki'] = $array_sum['jumlah_kader_khusus_laki_laki'] + $value->jumlah_kader_khusus_laki_laki;
                                            $array_sum['jumlah_kader_khusus_perempuan'] = $array_sum['jumlah_kader_khusus_perempuan'] + $value->jumlah_kader_khusus_perempuan;
                                            $array_sum['jumlah_tenaga_honorer_laki_laki'] = $array_sum['jumlah_tenaga_honorer_laki_laki'] + $value->jumlah_tenaga_honorer_laki_laki;
                                            $array_sum['jumlah_tenaga_honorer_perempuan'] = $array_sum['jumlah_tenaga_honorer_perempuan'] + $value->jumlah_tenaga_honorer_perempuan;
                                            $array_sum['jumlah_tenaga_bantuan_laki_laki'] = $array_sum['jumlah_tenaga_bantuan_laki_laki'] + $value->jumlah_tenaga_bantuan_laki_laki;
                                            $array_sum['jumlah_tenaga_bantuan_perempuan'] = $array_sum['jumlah_tenaga_bantuan_perempuan'] + $value->jumlah_tenaga_bantuan_perempuan;

                                        @endphp
                                        <tr>
                                            <td style="text-align: center;">{{$no}}</td>
                                            <td style="text-align: left;">{{$value->dusun->nama}}</td>
                                            <td style="text-align: center;">{{$value->jumlah_pkk_rw}}</td>
                                            <td style="text-align: center;">{{$value->jumlah_pkk_rt}}</td>
                                            <td style="text-align: center;">{{$value->jumlah_dasawisma}}</td>
                                            <td style="text-align: center;">{{$value->jumlah_krt}}</td>
                                            <td style="text-align: center;">{{$value->jumlah_kk}}</td>
                                            <td style="text-align: center;">{{$value->jumlah_laki_laki}}</td>
                                            <td style="text-align: center;">{{$value->jumlah_perempuan}}</td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center; background-color: #BDBDB9;"></td>
                                            <td style="text-align: center;"></td>



                                        </tr>
                                        @php
                                            $no++;
                                        @endphp
                                    @endforeach

                                </tbody>
                                <tfoot>
                                    <tr style="background-color: #BDBDB9;">
                                        <td style="text-align: center;" colspan="2">TP.PKK DESA {{ $nama_desa ? $nama_desa->value : '-'}}</td>

                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center; background-color: #BDBDB9;"></td>
                                        <td style="text-align: center;"></td>
                                    </tr>
                                    <tr style="font-weight: bold;">
                                        <td style="text-align: center;" colspan="2">JUMLAH</td>

                                        <td style="text-align: center;">{{$array_sum['jumlah_pkk_rw']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_pkk_rt']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_dasawisma']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_krt']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_kk']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_laki_laki']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_perempuan']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_kader_anggota_laki_laki']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_kader_anggota_perempuan']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_kader_umum_laki_laki']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_kader_umum_perempuan']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_kader_khusus_laki_laki']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_kader_khusus_perempuan']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_tenaga_honorer_laki_laki']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_tenaga_honorer_perempuan']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_tenaga_bantuan_laki_laki']}}</td>
                                        <td style="text-align: center;">{{$array_sum['jumlah_tenaga_bantuan_perempuan']}}</td>
                                        <td style="text-align: center;">-</td>

                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        @endif

                    </div>

                    {{-- <div class="col-lg-6 mx-auto">
                        <div class="course-item wow fadeInUp" data-wow-delay=".25s">
                            <div class="course-content">
                                <div class="course-meta">
                                    <table class="table">
                                        <tr>
                                            <th>{{ $jumlah_jiwa_laki_laki->title }}</th>
                                            <th>:</th>
                                            <th>{{ $jumlah_jiwa_laki_laki->value }}</th>
                                        </tr>
                                        <tr>
                                            <th>{{ $jumlah_jiwa_perempuan->title }}</th>
                                            <th>:</th>
                                            <th>{{ $jumlah_jiwa_perempuan->value }}</th>
                                        </tr>

                                        <tr>
                                            <th>{{ $total_jiwa->title }}</th>
                                            <th>:</th>
                                            <th>{{ $total_jiwa->value }}</th>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
                <p align="right">
                    <a href="{{route('frontend.dasawisma.rekapitulasi')}}" class="theme3-btn btn btn-sm mt-30">Lihat Selengkapnya<i class="fas fa-arrow-right-long"></i></a>
                </p>

            </div>
        </div>
        <!-- dasawisma area end -->

        <!-- Perangkat -->
        <div class="event-area bg py-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <div class="site-heading text-center">
                            <h2 class="site-title">Perangkat Desa<br><span> Desa Hutauruk</span></h2>
                        </div>
                    </div>
                </div>
                @php
                    $anggota = DB::table('front_organization_structural_officials')->where('structural_type',1)->orderBy('sequence', 'asc')->get();
                @endphp
                <div class="event-slider owl-carousel owl-theme">
                    @foreach ($anggota as $value)
                    <div class="event-item">
                        <div class="team-item wow fadeInUp" data-wow-delay=".25s">
                            <div class="team-img">
                                <img src="{{ URL::asset(Storage::url($value->image))}}" alt="thumb">
                            </div>
                            {{-- <div class="team-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-whatsapp"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                            </div> --}}
                            <div class="team-content">
                                <div class="team-bio">
                                    <h5><a href="#">{{$value->full_name}}</a></h5>
                                    {{-- <span class="text-success">{{$value->last_education}}</span><br> --}}
                                    <span class="text-primary">{{$value->positions}}</span>
                                </div>
                            </div>
                            <span class="team-social-btn"><i class="far fa-share-nodes"></i></span>
                        </div>
                    </div>
                    @endforeach

                </div>
                <p align="center">
                    <a href="{{route('frontend.dasawisma.rekapitulasi')}}" class="theme3-btn btn btn-sm mt-30">Lihat Selengkapnya<i class="fas fa-arrow-right-long"></i></a>
                </p>
            </div>
        </div>
        <!-- Perangkat end -->



        <!-- blog area -->
        <div class="blog-area pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mx-auto">
                        <div class="site-heading text-center">
                            <h2 class="site-title"><span>Berita & Informasi</span></h2>

                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($news as $value)
                        <div class="col-md-6 col-lg-4">
                            <div class="blog-item wow fadeInUp" data-wow-delay=".25s">
                                <div class="blog-date"><i class="fal fa-calendar-alt"></i> {{ $value->updated_at }}</div>
                                <div class="blog-item-img">
                                    <img src="{{asset(Storage::url($value->image))}}" alt="Thumb">
                                </div>
                                <div class="blog-item-info">
                                    <div class="blog-item-meta">
                                        <ul>
                                            <li><a href="#"><i class="far fa-user-circle"></i> Admin Desa Hutauruk</a></li>
                                            {{-- <li><a href="#"><i class="far fa-comments"></i> 03 Comments</a></li> --}}
                                        </ul>
                                    </div>
                                    <h4 class="blog-title">
                                        <a href="{{route('frontend.news.view',['id'=>$value->id])}}">{{ $value->title }}</a>
                                    </h4>
                                    <a class="theme-btn" href="{{route('frontend.news.view',['id'=>$value->id])}}">Baca Selengkapnya<i class="fas fa-arrow-right-long"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
                <p align="center">
                    <a href="{{route('frontend.news.index')}}" class="theme3-btn btn btn-sm mt-30">Lihat Seluruh Berita<i class="fas fa-arrow-right-long"></i></a>
                </p>
                <br><br>
            </div>
        </div>
        <!-- blog area end -->


@endsection
