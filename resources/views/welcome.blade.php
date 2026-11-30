
<x-layout>
    <main>

        {{-- Hero Section --}}
        <section class="container-fluid py-0">
            <div class="row justify-content-end align-items-center hero text-white">

                <div class="col-12 col-md-4">
                    <h1>Every Story Begins With an Idea.</h1>

                    <p class="fst-italic fw-bold">
                        Discover fresh perspectives, explore inspiring stories,
                        and dive into ideas that spark curiosity. Read, learn,
                        and share your voice with the world.
                    </p>

                    <a href="{{ route('create') }}" class="btn btn-light mt-2">
                        Start Writing
                    </a>
                </div>

            </div>
        </section>


        {{-- Categories Section --}}
        <section class="container py-5">

            <div class="text-center mb-4">
                <h2>Explore Categories</h2>
                <p>Discover stories that interest you.</p>
            </div>

            <div class="row g-4">

                @forelse ($categories as $category)

                    <div class="col-12 col-md-6 col-lg-4">

                        <a href="{{ route('categories.show', $category->id) }}"
                           class="text-decoration-none text-dark">

                            <div class="card h-100 shadow-sm border-0">

                                {{-- Category Image --}}
                                @if ($category->img)
                                    <img
                                        src="{{ asset('storage/' . $category->img) }}"
                                        class="card-img-top"
                                        alt="{{ $category->name }}"
                                        style="height: 220px; width: 100%; object-fit: cover;"
                                    >
                                @else
                                    <div class="bg-light text-muted d-flex align-items-center justify-content-center"
                                         style="height: 220px;">
                                        No image available
                                    </div>
                                @endif

                                <div class="card-body">

                                    <h5 class="card-title fw-bold">
                                        {{ $category->name }}
                                    </h5>

                                    <p class="card-text">
                                        {{ $category->description }}
                                    </p>

                                </div>

                            </div>

                        </a>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-info">
                            No categories available yet.
                        </div>
                    </div>

                @endforelse

            </div>

        </section>


        {{-- Latest Articles Section --}}
        <section class="container py-5">

            <div class="row mb-4">
                <div class="col-12 col-md-8">

                    <h2 class="fw-bold my-3">
                        Latest Articles
                    </h2>

                    <p class="fst-italic mb-0">
                        Stay curious and discover something new with every read.
                        Explore our latest articles filled with fresh perspectives,
                        inspiring stories, and valuable insights from different fields.
                        From technology and science to business, travel, and beyond,
                        find ideas that inform, inspire, and spark your imagination.
                    </p>

                </div>
            </div>


            {{-- Latest Articles from Database --}}
            <div class="row g-4">

                @forelse ($articles as $article)

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="card h-100 shadow-sm border-0">

                            {{-- Article Image --}}
                            @if ($article->img)
                                <img
                                    src="{{ asset('storage/' . $article->img) }}"
                                    class="card-img-top"
                                    alt="{{ $article->title }}"
                                    style="height: 230px; width: 100%; object-fit: cover;"
                                >
                            @else
                                <div class="bg-light text-muted d-flex align-items-center justify-content-center"
                                     style="height: 230px;">
                                    No image available
                                </div>
                            @endif


                            {{-- Article Details --}}
                            <div class="card-body">

                                <span class="badge bg-primary mb-2">
                                    {{ $article->category?->name ?? 'Uncategorized' }}
                                </span>

                                <h5 class="card-title fw-bold">
                                    {{ $article->title }}
                                </h5>

                                <p class="card-text">
                                    {{ $article->description }}
                                </p>

                            </div>


                            {{-- Article Date --}}
                            <div class="card-footer bg-white border-0 pb-3">

                                <small class="text-muted">
                                    Published
                                    {{ $article->created_at->format('d M Y') }}
                                </small>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            No articles published yet.
                            Be the first to publish an article!
                        </div>
                    </div>

                @endforelse

            </div>

        </section>

    </main>
</x-layout>
