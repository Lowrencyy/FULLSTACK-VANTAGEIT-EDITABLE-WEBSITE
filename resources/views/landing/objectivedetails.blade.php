@include('partials._header')

<x-layout>

    <div class="works-about-area reverse bg-gray overflow-hidden">
        <div class="container mt-50">
            <div class="works-about-items default-padding-bottom">
                <div class="row align-center">

                    <div class="col-lg-6">
                        {{-- added class para sa sizing --}}
                        <div class="thumb objective-image-wrapper">
                            @if (!empty($objective->image))
                                {{-- Kung may image sa objective, ito ang gagamitin --}}
                                <img 
                                    src="{{ asset($objective->image) }}" 
                                    alt="{{ $objective->title }}"
                                    class="objective-image"
                                >
                            @else
                                {{-- Kung wala, gamitin yung placeholder --}}
                                <img 
                                    src="{{ asset('main/assets/img/about/3.jpg') }}" 
                                    alt="Default objective image"
                                    class="objective-image"
                                >
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-6 info">
                        <h5>Our Objectives</h5>

                        <h2 class="title">{{ $objective->title }}</h2>

                        <p>{{ $objective->description }}</p>

                       <a href="{{ route('objectives.search') }}" class="btn btn-theme effect btn-sm">
    Read More Objectives
</a>
                    </div>

                </div>
            </div>
        </div>
    </div>

</x-layout>
