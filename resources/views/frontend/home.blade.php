@extends('layouts.frontend.app')

@section('content')
  	
<main class="main-content home-page">		
	
    @include('../layouts/frontend/partial/hero_section')

    @include('../layouts/frontend/partial/stat_section')

	@include('../layouts/frontend/partial/about_section')

	@include('../layouts/frontend/partial/services_section')

	
	<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content round-md p-3">
				<div class="modal-header border-0">
					<h5 class="modal-title fw-bold" id="serviceTitle"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>
				<div class="modal-body">
					<div class="icon mb-3">
						<i id="serviceIcon"></i>
					</div>
					<p id="serviceDetails" class="home-service-details-text">
						Product Details Product Details Product Details Product Details
					</p>
				</div>
				<div class="modal-footer border-0">
					<button type="button" class="btn primary_gradient_btn w-100" data-bs-dismiss="modal">বন্ধ করুন</button>
				</div>
			</div>
		</div>
	</div>

	@include('../layouts/frontend/partial/special_features')

	@include('../layouts/frontend/partial/product_section')

	@include('../layouts/frontend/partial/how_section')
    
    @include('../layouts/frontend/partial/review_section')

	@include('../layouts/frontend/partial/experience_section')
</main>


@endsection
