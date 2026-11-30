
<div class="col-12">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h2 class="mb-4">Create Article</h2>

            {{-- Success Message --}}
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit="store">

                {{-- Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label">
                        Title
                    </label>

                    <input
                        type="text"
                        id="title"
                        wire:model="title"
                        class="form-control"
                        placeholder="Enter article title"
                    >

                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label for="description" class="form-label">
                        Description
                    </label>

                    <textarea
                        id="description"
                        wire:model="description"
                        class="form-control"
                        rows="3"
                        placeholder="Enter a short description"
                    ></textarea>

                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Category --}}
                <div class="mb-3">
                    <label for="category_id" class="form-label">
                        Select Category
                    </label>

                    <select
                        id="category_id"
                        wire:model="category_id"
                        class="form-select"
                    >
                        <option value="">Choose a category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Featured Image --}}
                <div class="mb-3">
                    <label for="img" class="form-label">
                        Featured Image
                    </label>

                    <input
                        type="file"
                        id="img"
                        wire:model="img"
                        class="form-control"
                        accept="image/*"
                    >

                    {{-- Image Upload Loading --}}
                    <div wire:loading wire:target="img"
                         class="text-primary mt-2">
                        Uploading image...
                    </div>

                    {{-- Image Preview --}}
                    @if ($img)
                        <div class="mt-3">
                            <p class="text-muted">Image Preview:</p>

                            <img
                                src="{{ $img->temporaryUrl() }}"
                                class="img-thumbnail"
                                width="180"
                                alt="Image preview"
                            >
                        </div>
                    @endif

                    @error('img')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Content --}}
                <div class="mb-3">
                    <label for="content" class="form-label">
                        Article Content
                    </label>

                    <textarea
                        id="content"
                        wire:model="content"
                        class="form-control"
                        rows="8"
                        placeholder="Write your article here..."
                    ></textarea>

                    @error('content')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Publish Button --}}
                <button
                    type="submit"
                    class="btn btn-primary"
                    wire:loading.attr="disabled"
                    wire:target="store"
                >

                    <span wire:loading.remove wire:target="store">
                        Publish Article
                    </span>

                    <span wire:loading wire:target="store">
                        Publishing...
                    </span>

                </button>

            </form>

        </div>
    </div>

</div>
