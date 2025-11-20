<x-layout>
    @include('partials._header')

    <div id="blog" class="blog-area content-less default-padding bottom-less">

        <!-- Heading -->
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h4>OUR OBJECTIVES</h4>
                        <h2 class="title">Latest From Our Objectives</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="container mb-30">
            <form action="{{ route('objectives.search') }}" method="GET" class="blog-search-box">
                <input 
                    type="text" 
                    class="blog-search-input" 
                    name="search" 
                    placeholder="Search Objectives..." 
                    value="{{ request('search') }}"   {{-- para ma-retain yung search term --}}
                >
                <button class="blog-search-btn" type="submit">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>

        <!-- Objective List -->
        <div class="container">
            <div class="blog-items">
                <div class="row">

                    @forelse ($objectives as $objective)
                        <div class="single-item col-lg-4 col-md-6">
                            <div class="item">
                                <div class="thumb">
                                    <a href="{{ route('objectives.show', $objective->id) }}">
                                        @if (!empty($objective->image))
                                            {{-- dynamic image kung meron sa DB --}}
                                            <img 
                                                src="{{ asset($objective->image) }}" 
                                                alt="{{ $objective->title }}"
                                            >
                                        @else
                                            {{-- fallback placeholder kung wala --}}
                                            <img 
                                                src="{{ asset('main/assets/img/about/3.jpg') }}" 
                                                alt="Objective image"
                                            >
                                        @endif
                                    </a>
                                </div>
                                <div class="info">
                                    <div class="cats">
                                        <a href="{{ route('objectives.show', $objective->id) }}">Objective</a>
                                    </div>
                                    <h4>
                                        <a href="{{ route('objectives.show', $objective->id) }}">
                                            {{ $objective->title }}
                                        </a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-lg-12 text-center">
                            <h4>No objectives found.</h4>
                        </div>
                    @endforelse

                </div>
            </div>
        </div>

    </div>
</x-layout>


<img src="{{ asset('assets/img/blog/1.jpg') }}" alt="Thumb">
