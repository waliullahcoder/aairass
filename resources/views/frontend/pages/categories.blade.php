@extends('layouts.frontend.app')

@section('content')
  	
<main class="main-content">
	<section class="about-page">
	</section>
	<section class="product-section py-5 parallax-effect">
		<div class="container">
			<!-- Title -->
			<div class="text-center mb-5">
				<h2 class="fw-bold">আমাদের প্রোডাক্ট সমূহ</h2>
				<p class="text-muted">
					আমাদের রয়েছে প্রায় ৬০ টিরও বেশি ক্যাটেগরির ১০ হাজার প্লাস প্রোডাক্ট, যেগুলো আপনি সহজেই সেল করতে পারবেন অনলাইনে।
				</p>
			</div>

			<div class="product-container">
				         @foreach($categories as $category)
						<a href="{{route('products',$category->id)}}">
							<div class="product-card text-center">						
								<img src="{{asset($category->image)}}" alt="{{$category->name}}" class="img-fluid">
								<h6 class="mt-3">{{$category->name}}</h6>
							</div>
						</a>
						@endforeach
						
					</div>
		</div>
	</section>
</main>

@endsection
