<article class="container-fluid">
    <div class="row g-4">

        @foreach ($articles as $article)

            <div class="col-12 col-md-4">

                <div class="card shadow-sm" style="width: 250px;">

                    <img
                        src="{{ asset('storage/' . $article->img) }}"
                        class="card-img-top"
                        alt="{{ $article->title }}"
                        style="height: 150px; object-fit: cover;"
                    >

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $article->title }}
                        </h5>

                        {{-- Category name --}}
                        <span class="badge bg-primary">
                            {{ $article->category?->name ?? 'No category' }}
                        </span>

                        <h6 class="card-subtitle mb-2 text-body-secondary fst-italic">
                            {{ $article->description }}
                        </h6>

                        <p class="card-text">
                            {{ Str::limit($article->content, 80) }}
                        </p>

                        <a href="{{ route('articles.edit', $article->id) }}"
                           class="btn btn-warning">
                            Edit
                        </a>

                        <button type="button"
                                class="btn btn-danger"
                                wire:click="delete({{ $article->id }})">
                            Delete
                        </button>

                    </div>
                </div>

            </div>

        @endforeach

    </div>
</article>