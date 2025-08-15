@extends('layouts.main')

@section('content')
	<main id="main-container">
		<div class="content">
			@include('layouts.alert')
			<div class="container-fluid">
			    <div class="row">
			        <div class="col min-vh-100 p-4">
			            <!-- toggler -->
			            <button class="btn float-end" data-bs-toggle="offcanvas" data-bs-target="#offcanvas" role="button">
			                <i class="bi bi-arrow-right-square-fill fs-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvas"></i>
			            </button>
			            <h3>Welcomback to my Guys!</h3>
			        </div>
			    </div>
			</div>
		</div>
	</main>
@endsection
