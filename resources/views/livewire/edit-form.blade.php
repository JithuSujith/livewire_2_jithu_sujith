
<div class="col-12 col-md-8 mx-auto">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h2 class="mb-4">EDIT THE ARTICLE</h2>

            <form wire:submit="update">

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>

                    <input type="text"
                           wire:model="title"
                           class="form-control">

                    @error('title')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea wire:model="description"
                              class="form-control"
                              rows="3"></textarea>

                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Category --}}
                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select wire:model="category_id"
                            class="form-select">

                        <option value="">Select a category</option>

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

                {{-- Current Image --}}
                <div class="mb-3">
                    <label class="form-label">Current Image</label>

                    @if ($existingImage)
                        <div>
                            <img src="{{ asset('storage/' . $existingImage) }}"
                                 class="img-thumbnail mb-3"
                                 width="180"
                                 alt="Current article image">
                        </div>
                    @endif

                    <label class="form-label d-block">
                        Upload New Image (Optional)
                    </label>

                    <input type="file"
                           wire:model="img"
                           class="form-control"
                           accept="image/*">

                    @if ($img)
                        <img src="{{ $img->temporaryUrl() }}"
                             class="img-thumbnail mt-3"
                             width="180"
                             alt="New image preview">
                    @endif

                    @error('img')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Content --}}
                <div class="mb-3">
                    <label class="form-label">Content</label>

                    <textarea wire:model="content"
                              class="form-control"
                              rows="8"></textarea>

                    @error('content')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="btn btn-primary"
                        wire:loading.attr="disabled"
                        wire:target="update">

                    <span wire:loading.remove wire:target="update">
                        Update Article
                    </span>

                    <span wire:loading wire:target="update">
                        Updating...
                    </span>

                </button>

            </form>

        </div>
    </div>
</div>
