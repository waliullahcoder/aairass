<style>
	/* Category Floating Animation */
.featured-category-img {
    display: inline-block;
    animation: categoryFloat 3s ease-in-out infinite;
    will-change: transform;
}

@keyframes categoryFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-10px);
    }
}

/* প্রতিটা image আলাদা সময়ে উঠবে */
.product-card:nth-child(2n) .featured-category-img {
    animation-delay: 0.5s;
}

.product-card:nth-child(3n) .featured-category-img {
    animation-delay: 1s;
}

.product-card:nth-child(4n) .featured-category-img {
    animation-delay: 1.5s;
}

.product-card:nth-child(5n) .featured-category-img {
    animation-delay: 2s;
}

</style>

<section class="product-section py-5 parallax-effect">
    <div class="container">

        <!-- Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">আমাদের প্রোডাক্ট সমূহ</h2>

            <p class="text-muted">
                আমাদের রয়েছে প্রায় ৬০ টিরও বেশি ক্যাটেগরির ১০ হাজার প্লাস প্রোডাক্ট,
                যেগুলো আপনি সহজেই সেল করতে পারবেন অনলাইনে।
            </p>
        </div>

        <div class="product-container">

            @foreach($categories as $category)

                <a href="{{ route('products', $category->id) }}">

                    <div class="product-card text-center">

                        <img
                            src="{{ asset($category->image) }}"
                            alt="{{ $category->name }}"
                            class="img-fluid featured-category-img"
                        >

                        <h6>
                            {{ $category->name }}
                        </h6>

                    </div>

                </a>

            @endforeach

        </div>

    </div>
</section>