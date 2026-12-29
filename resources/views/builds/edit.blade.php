@extends('layouts.main')

@section('content')

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <section class="card build-card edit-build-card">
                    <div class="card-header">
                        <span class="badge badge-light">Edit Build</span>
                    </div>

                    <form action="{{ route('builds.update', $build->id) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="card-body">
                            @include('builds._form')

                            <div class="edit-section mt-3">
                                <h2 class="h6 mb-3">Add a Component</h2>

                                <div class="form-group">
                                    <label for="component-category">
                                        Component Category
                                    </label>

                                    <div class="category-controls">
                                        <select class="form-control" id="component-category" name="component_category">
                                            <option value="" selected>
                                                Select a category
                                            </option>
                                            @foreach ($componentCategories as $category)
                                                <option value="{{ $category->id }}">
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <a href="#" class="btn btn-outline-dark category-button">
                                            + New Category
                                        </a>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-8">
                                        <label for="component-name">Component Name</label>
                                        <input type="text" class="form-control" id="component-name" name="component_name"
                                            placeholder="e.g. AMD Ryzen 5 7600">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="component-price">Price</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">€</span>
                                            </div>
                                            <input type="number" class="form-control" id="component-price"
                                                name="component_price" min="0" step="0.01" placeholder="0.00">
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-outline-dark btn-sm">
                                    + Add Component
                                </button>
                            </div>

                            <div class="edit-section mt-4">
                                <h2 class="h6 mb-3">Current Components</h2>

                                <ul class="list-group component-summary">
                                    @foreach ($build->components as $component)
                                        <li class="list-group-item">
                                            <div>
                                                <small class="text-muted">{{ $component->componentCategory->name }}</small>
                                                <p class="mb-0">{{ $component->name }}</p>
                                            </div>
                                            <span class="component-price">€{{ number_format($component->price, 2) }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="d-flex justify-content-between mt-3">
                                    <span class="text-muted">Total Component Cost</span>
                                    <strong>
                                        {{ number_format($build->components->sum('price'), 2) }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <button type="submit" class="btn btn-success flex-fill mr-2">
                                Save Changes
                            </button>

                            <a href="{{ route('builds.index') }}" class="btn btn-danger flex-fill ml-2">
                                Cancel
                            </a>
                        </div>

                    </form>
                </section>
            </div>
        </div>
    </main>

@endsection