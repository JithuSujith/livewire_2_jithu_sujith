<x-layout>
    <div class="container">
        <div class="row">
          <h1>{{ $category->name }}</h1>

    <p>{{ $category->description }}</p>

    <div class="row">

        @forelse($articles as $article)

            <div class="col-md-4 mb-4">

                <div class="card">

                    <img
                        src="{{ asset($article->img) }}"
                        class="card-img-top"
                        alt="{{ $article->title }}"
                    >

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $article->title }}
                        </h5>

                        <p class="card-text">
                            {{ $article->description }}
                        </p>

                    </div>

                </div>

            </div>

        @empty

            <p>No articles available in this category.</p>

        @endforelse

    </div>  
        </div>
    </div>
</x-layout>