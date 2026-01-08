@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="panel panel-primary">
		<div class="tab-menu-heading">
			<div class="tabs-menu ">
				<!-- Tabs -->
				<ul class="nav panel-tabs">
					<li class=""><a href="{{ route('admin.dashboard') }}?menu=keagamaan&agama=islam" class="@if($request->menu=='keagamaan' || $request->menu==null ) active @endif">Keagamaan</a></li>
					<li><a href="{{ route('admin.dashboard') }}?menu=pendidikan&agama=islam" class="@if($request->menu=='pendidikan') active @endif" >Pendidikan</a></li>
                </ul>
			</div>
		</div>
		<div class="panel-body tabs-menu-body">
			<div class="tab-content">
				<div class="tab-pane @if($request->menu=='keagamaan'||$request->menu==null) active @endif" id="keagamaan">
                    <div class="panel panel-primary">
											<div class="tab-menu-heading">
												<div class="tabs-menu ">
													<!-- Tabs -->
													<ul class="nav panel-tabs">
														<li class=""><a href="{{ route('admin.dashboard') }}?menu=keagamaan&agama=islam" class="@if($request->agama=='islam' ||$request->agama==null ) active @endif">Islam</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=keagamaan&agama=kristen" class="@if($request->agama=='kristen') active @endif">Kristen</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=keagamaan&agama=katolik" class="@if($request->agama=='katolik') active @endif">Katolik</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=keagamaan&agama=hindu" class="@if($request->agama=='hindu') active @endif">Hindu</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=keagamaan&agama=buddha" class="@if($request->agama=='buddha') active @endif">Buddha</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=keagamaan&agama=khonghucu" class="@if($request->agama=='khonghucu') active @endif">Khonghucu</a></li>
													</ul>
												</div>
											</div>
											<div class="panel-body tabs-menu-body">
												<div class="tab-content">
													<div class="tab-pane active">
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Tokoh Agama</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($tokohAgama)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Pilihan Doa</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($pilihanDoa)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Materi Keagamaan</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($materiKeagamaan)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	@if($request->agama=="islam"||$request->agama=="kristen"||$request->agama=="katolik"||$request->agama=="hindu"||$request->agama=="buddha"||$request->agama==null)
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Tempat Ibadah</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($tempatIbadah)}}</h1>
																		</div>
																	</div>
																	@endif
																	@if($request->agama=="islam"||$request->agama=="kristen" ||$request->agama==null)
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Ormas</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($ormas)}}</h1>
																		</div>
																	</div>
																	@endif
																	<div class="col-lg-4">
																		<div class="card-body border-right iconfont text-center">
																			<h6 class="text-uppercase">Video Rohani</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($videoRohani)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@if($request->agama=="islam"||$request->agama==null)
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Asrama Haji</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($asramaHaji)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">KUA</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($kua)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">PLHUT</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($plhut)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">PIHK</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($pihk)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">PPIU</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($ppiu)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@endif
													</div>
												</div>
											</div>
										</div>                          
				</div>
				<div class="tab-pane @if($request->menu=='pendidikan') active @endif" id="pendidikan">
										<div class="panel panel-primary">
											<div class="tab-menu-heading">
												<div class="tabs-menu ">
													<!-- Tabs -->
													<ul class="nav panel-tabs">
														<li class=""><a href="{{ route('admin.dashboard') }}?menu=pendidikan&agama=islam" class="@if($request->agama=='islam' ||$request->agama==null ) active @endif">Islam</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=pendidikan&agama=kristen" class="@if($request->agama=='kristen') active @endif">Kristen</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=pendidikan&agama=katolik" class="@if($request->agama=='katolik') active @endif">Katolik</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=pendidikan&agama=hindu" class="@if($request->agama=='hindu') active @endif">Hindu</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=pendidikan&agama=buddha" class="@if($request->agama=='buddha') active @endif">Buddha</a></li>
														<li><a href="{{ route('admin.dashboard') }}?menu=pendidikan&agama=khonghucu" class="@if($request->agama=='khonghucu') active @endif">Khonghucu</a></li>
													</ul>
												</div>
											</div>
											<div class="panel-body tabs-menu-body">
												<div class="tab-content">
													<div class="tab-pane active">

														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">E-Pustaka</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($bukuPelajaran)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Video Pembelajaran</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($videoPelajaran)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>

														<div class="container"><h4>Lembaga Pendidikan</h4></div>

														@if($request->agama=="islam"||$request->agama==null)
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Pesantren</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($pesantren)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">PDF</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($pdf)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">SPM</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($spm)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Ma'had Aly</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($mahadAly)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">LPQ</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($lpq)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">MDT</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($mdt)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Kesetaraan</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($kesetaraan)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Madrasah</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($madrasah)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@endif

														@if($request->agama=="kristen")
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Sekolah Menengah Teologi</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($sekolahMengahTeologi)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Perguruan Tinggi Kristen</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($perguruanTinggi)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@endif

														@if($request->agama=="katolik")
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Taman Seminari</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($tamanSeminari)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Sekolah Menengah Agama</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($sekolahMenengahAgama)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Perguruan Tinggi Katolik</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($perguruanTinggi)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@endif

														@if($request->agama=="hindu")
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Pasraman</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($pasraman)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@endif

														@if($request->agama=="buddha")
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Sekolah Minggu Buddha</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($sekolahMingguBuddha)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Nava Dhammaseka</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($navaDhammaseka)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Mula Dhammaseka</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($mulaDhammaseka)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Pusdiklat</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($pusdiklat)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Dhammaseka</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($dhammaseka)}}</h1>
																		</div>
																	</div>
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Budhasiswa</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($budhasiswa)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Muda Dhammasekha</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($mudaDhammasekha)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@endif

														@if($request->agama=="khonghucu")
														<div class="col-lg-12">
															<div class="card icon-iconfont">
																<div class="row">
																	<div class="col-lg-4 border-right">
																		<div class="card-body iconfont text-center">
																			<h6 class="text-uppercase">Sekolah Minggu</h6>
																			<h1 class="mt-4 mb-0 text-dark mainvalue font-weight-semibold">{{number_format($sekolahMinggu)}}</h1>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														@endif
														
													</div>
												</div>
											</div>													
										</div>
				</div>
			</div>
		</div>
</div>

@endsection